<?php

namespace Tests\Feature;

use App\Models\Masukan;
use App\Models\User;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\DatabaseTestCase;

/**
 * Iteration 8: the interface. Opens every staff page for both roles, which also proves that
 * the shared menu renders everywhere, and checks the menu, the dashboard and the shared screens.
 */
class AntarmukaTest extends DatabaseTestCase
{
    public static function peran(): array
    {
        return ['Admin' => ['admin'], 'Petugas' => ['petugas']];
    }

    private function staf(string $panel): User
    {
        return $this->user($panel === 'admin' ? User::ROLE_ADMIN : User::ROLE_PETUGAS);
    }

    private function halaman(string $panel, string $nama, mixed $param = null)
    {
        return $this->get($param ? route($panel.'.'.$nama, $param) : route($panel.'.'.$nama));
    }

    // ------------------------------------------------------------------ every page opens

    #[DataProvider('peran')]
    public function test_every_staff_page_opens(string $panel): void
    {
        $this->actingAs($this->staf($panel));

        $biasa = [
            'dashboard', 'pemesanan.index', 'langsung', 'pinjam.index', 'pinjam.riwayat', 'jatuh-tempo.index',
            'perpanjangan.index', 'tahanan.index', 'alat-kesehatan.index', 'alat-kesehatan.create',
            'kategori.index', 'denda.index', 'masukan.index', 'performa.index', 'profil', 'password',
        ];

        $khusus = $panel === 'admin'
            ? ['pengguna.index', 'pengaturan', 'log-aktivitas.index', 'kategori.create']
            : ['warga.index'];

        foreach (array_merge($biasa, $khusus) as $nama) {
            $this->halaman($panel, $nama)->assertOk();
        }

        foreach (['peminjaman', 'denda', 'penggunaan'] as $jenis) {
            $this->halaman($panel, 'laporan', $jenis)->assertOk();
        }
    }

    // ------------------------------------------------------------------ sidebar

    #[DataProvider('peran')]
    public function test_the_sidebar_has_dropdown_groups_and_single_entries(string $panel): void
    {
        $html = $this->actingAs($this->staf($panel))->halaman($panel, 'dashboard')->assertOk()->getContent();

        foreach (['Peminjaman', 'Alat & Stok', 'Masukan', 'Laporan', 'Denda'] as $label) {
            $this->assertStringContainsString(e($label), $html);
        }

        // Admin: Dashboard + 5 groups + Denda + Pengguna = 8 entries; Petugas: 7 entries
        $this->assertSame($panel === 'admin' ? 5 : 4, substr_count($html, 'data-grup="'));

        if ($panel === 'admin') {
            $this->assertStringContainsString('data-grup="sistem"', $html);
            $this->assertStringContainsString('Log Aktivitas', $html);
            $this->assertStringContainsString('Pengguna', $html);
        } else {
            $this->assertStringNotContainsString('data-grup="sistem"', $html);
            $this->assertStringNotContainsString('Log Aktivitas', $html);
            $this->assertStringNotContainsString('Pengaturan', $html);
        }
    }

    #[DataProvider('peran')]
    public function test_only_the_group_with_the_current_page_is_open(string $panel): void
    {
        $this->actingAs($this->staf($panel));

        $kasus = [
            ['kategori.index', null, 'alat-stok'],
            ['masukan.index', null, 'masukan'],
            ['laporan', 'penggunaan', 'laporan'],
            ['jatuh-tempo.index', null, 'peminjaman'],
        ];

        foreach ($kasus as [$nama, $param, $grup]) {
            $html = $this->halaman($panel, $nama, $param)->getContent();

            $this->assertStringContainsString('class="nav-item menu-open" data-grup="'.$grup.'"', $html);
            $this->assertSame(1, substr_count($html, 'menu-open'), "Halaman {$nama}: hanya satu grup boleh terbuka");
        }

        // The dashboard is a single entry, so no group is open
        $this->assertSame(0, substr_count($this->halaman($panel, 'dashboard')->getContent(), 'menu-open'));
    }

    #[DataProvider('peran')]
    public function test_new_feedback_count_shows_on_the_group_and_on_kotak_masuk(string $panel): void
    {
        $staf = $this->staf($panel);
        $warga = $this->user(User::ROLE_WARGA);
        $alat = $this->alat();

        $html = $this->actingAs($staf)->halaman($panel, 'dashboard')->getContent();
        $this->assertSame(0, substr_count($html, 'lencana-masukan'));

        foreach (range(1, 2) as $_) {
            Masukan::create([
                'user_id' => $warga->id, 'alat_id' => $alat->id,
                'jenis' => 'ulasan', 'sentimen' => 'positif', 'status' => 'Baru',
            ]);
        }

        $html = $this->halaman($panel, 'dashboard')->getContent();
        $this->assertSame(2, substr_count($html, 'lencana-masukan'));
        $this->assertSame(2, substr_count($html, 'lencana-masukan">2</span>'));
    }

    // ------------------------------------------------------------------ account menu

    #[DataProvider('peran')]
    public function test_profile_password_and_logout_are_in_the_top_bar_menu(string $panel): void
    {
        $html = $this->actingAs($this->staf($panel))->halaman($panel, 'dashboard')->getContent();

        $this->assertSame(1, substr_count($html, 'Ganti Password'));
        $this->assertSame(1, substr_count($html, 'Keluar'));
        $this->assertSame(1, substr_count($html, route($panel.'.profil')));
        $this->assertStringContainsString('id="menuAkun"', $html);
    }

    // ------------------------------------------------------------------ dashboard

    #[DataProvider('peran')]
    public function test_dashboard_counters_are_in_rows_of_two_two_and_three(string $panel): void
    {
        $respons = $this->actingAs($this->staf($panel))->halaman($panel, 'dashboard')->assertOk();
        $html = $respons->getContent();

        $respons->assertSeeInOrder(['>Data</h5>', '>Layanan berjalan</h5>', '>Perlu perhatian</h5>'], false);
        $respons->assertDontSee('Kartu bertanda');

        preg_match_all('/data-baris="(\d)"/', $html, $baris);
        $this->assertSame(['2', '2', '3'], $baris[1]);

        // 7 counters, and every one links to its list
        $this->assertSame(7, substr_count($html, 'class="small-box bg-'));
        $this->assertSame(7, substr_count($html, 'small-box-footer'));
    }

    // ------------------------------------------------------------------ merged screens

    public function test_the_duplicated_views_are_gone_and_the_shared_ones_exist(): void
    {
        foreach ([
            'admin.alat.index', 'admin.alat.form', 'petugas.alat.index', 'petugas.alat.form',
            'admin.kategori.index', 'petugas.kategori.index',
            'admin.partials.aksi', 'admin.partials.datatables', 'welcome',
        ] as $lama) {
            $this->assertFalse(view()->exists($lama), "Tampilan lama {$lama} masih ada dan harus dihapus.");
        }

        foreach ([
            'staff.alat.index', 'staff.alat.form', 'staff.kategori.index',
            'partials.aksi', 'partials.datatables', 'partials.pesan', 'partials.menu-staff', 'partials.kartu-dashboard',
        ] as $baru) {
            $this->assertTrue(view()->exists($baru), "Tampilan bersama {$baru} tidak ditemukan.");
        }
    }

    #[DataProvider('peran')]
    public function test_the_shared_screens_adapt_to_the_role(string $panel): void
    {
        $this->actingAs($this->staf($panel));
        $alat = $this->alat(5);
        $adalahAdmin = $panel === 'admin';

        // Category list: the add button is for Admin only
        $kategori = $this->halaman($panel, 'kategori.index')->assertOk();
        $adalahAdmin ? $kategori->assertSee('Tambah Kategori') : $kategori->assertDontSee('Tambah Kategori');

        // Equipment form: the daily tariff field is for Admin only
        foreach ([$this->get(route($panel.'.alat-kesehatan.create')), $this->get(route($panel.'.alat-kesehatan.edit', $alat->id))] as $form) {
            $form->assertOk()->assertSee('name="nama_alat"', false);

            if ($adalahAdmin) {
                $form->assertSee('name="tarif_denda_harian"', false);
            } else {
                $form->assertDontSee('name="tarif_denda_harian"', false);
                $form->assertSee('hanya Admin yang dapat mengubahnya');
            }
        }

        // "Dibooking" now reads "Dipesan" wherever it is visible
        $this->halaman($panel, 'alat-kesehatan.index')->assertSee('Dipesan')->assertDontSee('Dibooking');
        $this->get(route($panel.'.alat-kesehatan.edit', $alat->id))->assertSee('dipesan 0');
    }

    // ------------------------------------------------------------------ shared pieces

    public function test_the_flash_partial_shows_info_messages_in_the_panel(): void
    {
        $this->actingAs($this->staf('admin'))
            ->withSession(['info' => 'Ini pesan info', 'error' => 'Ini pesan galat'])
            ->get(route('admin.dashboard'))
            ->assertSee('Ini pesan info')
            ->assertSee('alert-info', false)
            ->assertSee('Ini pesan galat')
            ->assertSee('alert-danger', false);
    }

    public function test_the_table_language_is_set_once_per_page(): void
    {
        $this->actingAs($this->staf('petugas'));

        foreach (['alat-kesehatan.index', 'pemesanan.index', 'masukan.index'] as $nama) {
            $this->assertSame(1, substr_count($this->halaman('petugas', $nama)->getContent(), 'i18n/id.json'));
        }
    }

    // ------------------------------------------------------------------ files

    public function test_project_files_use_unix_line_endings(): void
    {
        $folder = [
            app_path(), resource_path(), base_path('routes'), base_path('tests'), base_path('public/css'),
            database_path('migrations'), database_path('seeders'), lang_path(),
        ];

        foreach ($folder as $dir) {
            foreach (File::allFiles($dir) as $berkas) {
                $this->assertStringNotContainsString("\r\n", $berkas->getContents(), "{$berkas->getPathname()} memakai akhir baris Windows (CRLF).");
            }
        }
    }

    #[DataProvider('peran')]
    public function test_the_old_sumbangan_name_is_gone_from_the_screens(string $panel): void
    {
        $this->actingAs($this->staf($panel));

        foreach (['dashboard', 'denda.index', 'pinjam.index', 'alat-kesehatan.create'] as $nama) {
            $this->halaman($panel, $nama)->assertOk()->assertDontSee('Sumbangan');
        }

        foreach (['peminjaman', 'denda', 'penggunaan'] as $jenis) {
            $this->halaman($panel, 'laporan', $jenis)->assertOk()->assertDontSee('Sumbangan');
        }

        if ($panel === 'admin') {
            $this->halaman($panel, 'pengaturan')->assertOk()->assertDontSee('Sumbangan');
        }

        // The menu entry and the page are called Denda
        $this->halaman($panel, 'denda.index')->assertSee('Denda');
    }

    public function test_the_sumbangan_files_are_gone(): void
    {
        $this->assertFileDoesNotExist(app_path('Http/Controllers/Staff/SumbanganController.php'));
        $this->assertDirectoryDoesNotExist(resource_path('views/staff/sumbangan'));
        $this->assertFileExists(app_path('Http/Controllers/Staff/DendaController.php'));
        $this->assertFileExists(resource_path('views/staff/denda/index.blade.php'));
        $this->assertFileExists(resource_path('views/staff/denda/kwitansi.blade.php'));
    }

    public function test_the_duplicated_controllers_are_gone(): void
    {
        foreach (['Admin/AlatKesehatanController', 'Admin/KategoriController', 'Petugas/AlatKesehatanController', 'Petugas/KategoriController'] as $lama) {
            $this->assertFileDoesNotExist(app_path("Http/Controllers/{$lama}.php"), "{$lama} dipakai bersama di Staff dan harus dihapus.");
        }

        foreach (['AlatKesehatanController', 'KategoriController'] as $baru) {
            $this->assertFileExists(app_path("Http/Controllers/Staff/{$baru}.php"));
        }
    }

    public function test_code_has_no_inline_styles_either(): void
    {
        foreach (File::allFiles(app_path()) as $berkas) {
            $this->assertStringNotContainsString(' style="', $berkas->getContents(), "{$berkas->getPathname()} memakai style= sebaris; pakai kelas dari public/css/efaskes.css.");
        }
    }

    public function test_views_have_no_inline_styles_except_the_pdf_templates(): void
    {
        foreach (File::allFiles(resource_path('views')) as $berkas) {
            if (in_array($berkas->getFilename(), ['pdf.blade.php', 'kwitansi.blade.php', 'bukti.blade.php'], true)) {
                continue;
            }

            $this->assertStringNotContainsString(' style="', $berkas->getContents(), "{$berkas->getPathname()} memakai style= sebaris; pindahkan ke public/css/efaskes.css.");
        }
    }

    // ------------------------------------------------------------------ warga home

    public function test_warga_home_shows_the_warga_own_counters(): void
    {
        $warga = $this->user(User::ROLE_WARGA);
        $alat = $this->alat();

        $this->unit($warga, $alat, ['jatuh_tempo' => now()->subDay()]);      // overdue
        $this->unit($warga, $alat, ['jatuh_tempo' => now()->addDay()]);      // due soon
        $this->unit($warga, $alat, ['jatuh_tempo' => now()->addDays(10)]);   // far away
        $this->unit($this->user(User::ROLE_WARGA), $alat, ['jatuh_tempo' => now()->subDay()]); // someone else's

        $this->actingAs($warga)->get(route('warga.home'))
            ->assertOk()
            ->assertViewHas('jumlahPinjam', 3)
            ->assertViewHas('jumlahSegera', 2)
            ->assertViewHas('jumlahKeranjang', 0)
            ->assertViewHas('jumlahPemesanan', 0)
            ->assertSee('Segera jatuh tempo atau terlambat');
    }

    public function test_public_and_login_pages_still_open(): void
    {
        $this->get('/')->assertOk();
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }
}
