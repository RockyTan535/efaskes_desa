<?php

namespace Tests\Feature;

use App\Models\AlatKesehatan;
use App\Models\Kategori;
use App\Models\LogAktivitas;
use App\Models\User;
use Tests\DatabaseTestCase;

/**
 * The equipment and category controllers are shared by Admin and Petugas (iteration 8).
 * These tests pin down what each role may do, so the merge changed nothing.
 */
class AlatKategoriTest extends DatabaseTestCase
{
    private function admin(): User
    {
        return $this->user(User::ROLE_ADMIN);
    }

    private function petugas(): User
    {
        return $this->user(User::ROLE_PETUGAS);
    }

    private function isian(Kategori $kategori, array $o = []): array
    {
        return array_merge([
            'kategori_id'  => $kategori->id,
            'nama_alat'    => 'Kursi Roda',
            'deskripsi'    => 'Untuk dipinjam',
            'jumlah_total' => 4,
        ], $o);
    }

    // ------------------------------------------------------------------ adding equipment

    public function test_admin_adds_equipment_with_the_tariff_they_enter(): void
    {
        $kategori = Kategori::create(['nama_kategori' => 'Mobilitas']);

        $this->actingAs($this->admin())
            ->post(route('admin.alat-kesehatan.store'), $this->isian($kategori, ['tarif_denda_harian' => 3000]))
            ->assertRedirect(route('admin.alat-kesehatan.index'))
            ->assertSessionHas('success');

        $alat = AlatKesehatan::firstOrFail();
        $this->assertSame(3000, (int) $alat->tarif_denda_harian);
        $this->assertSame(4, (int) $alat->stok);
        $this->assertSame(0, (int) $alat->dibooking);
        $this->assertSame(1, LogAktivitas::where('aksi', 'stok.alat_baru')->count());
    }

    public function test_admin_must_enter_a_tariff(): void
    {
        $kategori = Kategori::create(['nama_kategori' => 'Mobilitas']);

        $this->actingAs($this->admin())
            ->post(route('admin.alat-kesehatan.store'), $this->isian($kategori))
            ->assertSessionHasErrors('tarif_denda_harian');

        $this->assertSame(0, AlatKesehatan::count());
    }

    public function test_petugas_adds_equipment_at_the_default_tariff_and_cannot_set_one(): void
    {
        $kategori = Kategori::create(['nama_kategori' => 'Mobilitas']);

        $this->actingAs($this->petugas())
            ->post(route('petugas.alat-kesehatan.store'), $this->isian($kategori, ['tarif_denda_harian' => 99999]))
            ->assertRedirect(route('petugas.alat-kesehatan.index'))
            ->assertSessionHas('success');

        $this->assertSame(2000, (int) AlatKesehatan::firstOrFail()->tarif_denda_harian);   // default from Pengaturan
    }

    // ------------------------------------------------------------------ editing equipment

    public function test_only_admin_can_change_the_tariff_when_editing(): void
    {
        $alat = $this->alat(5);
        $isian = $this->isian($alat->kategori, ['nama_alat' => $alat->nama_alat, 'jumlah_total' => 5]);

        $this->actingAs($this->petugas())
            ->put(route('petugas.alat-kesehatan.update', $alat->id), $isian + ['tarif_denda_harian' => 12345])
            ->assertSessionHas('success');
        $this->assertSame(2000, (int) $alat->fresh()->tarif_denda_harian);

        $this->actingAs($this->admin())
            ->put(route('admin.alat-kesehatan.update', $alat->id), $isian + ['tarif_denda_harian' => 5000])
            ->assertSessionHas('success');
        $this->assertSame(5000, (int) $alat->fresh()->tarif_denda_harian);

        $this->assertStringContainsString('Tarif harian', LogAktivitas::where('aksi', 'stok.ubah')->firstOrFail()->deskripsi);
    }

    public function test_the_total_cannot_drop_below_the_units_in_use(): void
    {
        $alat = $this->alat(3, ['dibooking' => 2]);   // total 5, 2 reserved

        $this->actingAs($this->petugas())
            ->put(route('petugas.alat-kesehatan.update', $alat->id), $this->isian($alat->kategori, ['nama_alat' => $alat->nama_alat, 'jumlah_total' => 1]))
            ->assertSessionHasErrors('jumlah_total');

        $this->actingAs($this->petugas())
            ->put(route('petugas.alat-kesehatan.update', $alat->id), $this->isian($alat->kategori, ['nama_alat' => $alat->nama_alat, 'jumlah_total' => 6]))
            ->assertSessionHas('success');

        $this->assertSame(4, (int) $alat->fresh()->stok);   // 6 in total, 2 reserved
    }

    // ------------------------------------------------------------------ deleting equipment

    public function test_admin_deletes_unused_equipment_but_not_equipment_in_use(): void
    {
        $admin = $this->admin();
        $bebas = $this->alat(3);
        $terpakai = $this->alat(3, ['dibooking' => 1]);

        $this->actingAs($admin)->delete(route('admin.alat-kesehatan.destroy', $terpakai->id))->assertSessionHas('error');
        $this->assertNotNull($terpakai->fresh());

        $this->actingAs($admin)->delete(route('admin.alat-kesehatan.destroy', $bebas->id))->assertSessionHas('success');
        $this->assertNull($bebas->fresh());
        $this->assertSame(1, LogAktivitas::where('aksi', 'stok.hapus')->count());
    }

    public function test_petugas_cannot_delete_equipment(): void
    {
        $alat = $this->alat(3);

        $this->actingAs($this->petugas())->delete('/petugas/alat-kesehatan/'.$alat->id)->assertStatus(405);
        $this->assertNotNull($alat->fresh());
    }

    // ------------------------------------------------------------------ categories

    public function test_admin_manages_categories(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.kategori.store'), ['nama_kategori' => 'Mobilitas'])
            ->assertRedirect(route('admin.kategori.index'));
        $kategori = Kategori::firstOrFail();

        $this->actingAs($admin)->put(route('admin.kategori.update', $kategori->id), ['nama_kategori' => 'Alat bantu jalan'])
            ->assertSessionHas('success');
        $this->assertSame('Alat bantu jalan', $kategori->fresh()->nama_kategori);

        // a category that still has equipment cannot be deleted
        $this->alat(1, ['kategori_id' => $kategori->id]);
        $this->actingAs($admin)->delete(route('admin.kategori.destroy', $kategori->id))->assertSessionHas('error');
        $this->assertNotNull($kategori->fresh());

        $kosong = Kategori::create(['nama_kategori' => 'Kosong']);
        $this->actingAs($admin)->delete(route('admin.kategori.destroy', $kosong->id))->assertSessionHas('success');
        $this->assertNull($kosong->fresh());
    }

    public function test_petugas_can_only_read_the_category_list(): void
    {
        $petugas = $this->petugas();
        $kategori = Kategori::create(['nama_kategori' => 'Mobilitas']);

        $this->actingAs($petugas)->get(route('petugas.kategori.index'))->assertOk();
        $this->actingAs($petugas)->post('/petugas/kategori', ['nama_kategori' => 'Baru'])->assertStatus(405);
        $this->actingAs($petugas)->get('/admin/kategori/create')->assertForbidden();
        $this->actingAs($petugas)->delete('/admin/kategori/'.$kategori->id)->assertForbidden();

        $this->assertSame(1, Kategori::count());
    }

    public function test_the_category_table_has_an_action_column_for_admin_only(): void
    {
        Kategori::create(['nama_kategori' => 'Mobilitas']);

        $isi = fn (User $u, string $rute) => $this->actingAs($u)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get(route($rute))->assertOk()->getContent();

        $this->assertStringContainsString('"aksi"', $isi($this->admin(), 'admin.kategori.index'));
        $this->assertStringNotContainsString('"aksi"', $isi($this->petugas(), 'petugas.kategori.index'));
    }
}
