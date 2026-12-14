<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\AktivitasLog;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    // One definition drives the form and the validation
    private function grup(): array
    {
        return [
            'Data Klinik' => [
                'klinik_nama' => [
                    'label' => 'Nama klinik / posyandu', 'type' => 'text', 'default' => 'E-Faskes Desa',
                    'rules' => ['required', 'string', 'max:120'],
                ],
                'klinik_alamat' => [
                    'label' => 'Alamat', 'type' => 'textarea', 'default' => '',
                    'rules' => ['required', 'string', 'max:300'],
                ],
                'klinik_telepon' => [
                    'label' => 'Nomor telepon', 'type' => 'text', 'default' => '',
                    'rules' => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
                ],
                'klinik_email' => [
                    'label' => 'Email', 'type' => 'email', 'default' => '',
                    'rules' => ['nullable', 'email', 'max:120'],
                ],
                'klinik_jam_layanan' => [
                    'label' => 'Jam layanan', 'type' => 'text', 'default' => '',
                    'rules' => ['required', 'string', 'max:200'],
                ],
                'klinik_catatan_pengambilan' => [
                    'label' => 'Catatan pengambilan', 'type' => 'textarea', 'default' => '',
                    'rules' => ['nullable', 'string', 'max:500'],
                    'help'  => 'Dicetak pada bukti pemesanan.',
                ],
            ],
            'Aturan Peminjaman' => [
                'batas_pemesanan' => [
                    'label' => 'Batas jenis alat yang menunggu diambil', 'type' => 'number', 'default' => 3,
                    'rules' => ['required', 'integer', 'min:1', 'max:50'],
                    'help'  => 'Dihitung dari keranjang ditambah pemesanan aktif. Alat yang sudah diambil tidak dihitung lagi.',
                ],
                'masa_ambil_jam' => [
                    'label' => 'Batas waktu pengambilan (jam)', 'type' => 'number', 'default' => 24,
                    'rules' => ['required', 'integer', 'min:1', 'max:720'],
                    'help'  => 'Waktu sejak pemesanan sebelum pemesanan dianggap lewat batas.',
                ],
                'masa_tenggang_jam' => [
                    'label' => 'Masa tenggang keterlambatan (jam)', 'type' => 'number', 'default' => 24,
                    'rules' => ['required', 'integer', 'min:0', 'max:720'],
                    'help'  => 'Selisih waktu setelah jatuh tempo sebelum denda mulai dihitung.',
                ],
                'durasi_default_hari' => [
                    'label' => 'Lama peminjaman bawaan (hari)', 'type' => 'number', 'default' => 7,
                    'rules' => ['required', 'integer', 'min:1', 'max:3650'],
                    'help'  => 'Mengisi formulir pengambilan; petugas dapat mengubahnya per alat.',
                ],
                'perpanjangan_maks_hari' => [
                    'label' => 'Perpanjangan maksimal (hari)', 'type' => 'number', 'default' => 7,
                    'rules' => ['required', 'integer', 'min:1', 'max:365'],
                    'help'  => 'Batas hari yang dapat diminta warga dalam satu permintaan perpanjangan.',
                ],
                'jatuh_tempo_segera_hari' => [
                    'label' => 'Pengingat jatuh tempo (hari)', 'type' => 'number', 'default' => 2,
                    'rules' => ['required', 'integer', 'min:1', 'max:30'],
                    'help'  => 'Unit yang jatuh tempo dalam jumlah hari ini muncul sebagai "segera jatuh tempo" di daftar Jatuh Tempo dan dashboard.',
                ],
                'tarif_default' => [
                    'label' => 'Tarif bawaan denda per hari (Rp)', 'type' => 'number', 'default' => 2000,
                    'rules' => ['required', 'integer', 'min:0', 'max:10000000'],
                    'help'  => 'Dipakai untuk alat yang ditambahkan oleh Petugas.',
                ],
            ],
        ];
    }

    public function edit()
    {
        $grup = $this->grup();
        $nilai = [];

        foreach ($grup as $fields) {
            foreach ($fields as $key => $f) {
                $nilai[$key] = Setting::ambil($key, $f['default'] ?? '');
            }
        }

        return view('admin.pengaturan.edit', compact('grup', 'nilai'));
    }

    public function update(Request $request)
    {
        $rules = [];
        $labels = [];
        $default = [];

        foreach ($this->grup() as $fields) {
            foreach ($fields as $key => $f) {
                $rules[$key] = $f['rules'];
                $labels[$key] = $f['label'];
                $default[$key] = $f['default'] ?? '';
            }
        }

        $data = $request->validate($rules, [], $labels);

        $perubahan = [];

        foreach ($data as $key => $value) {
            $lama = (string) Setting::ambil($key, $default[$key] ?? '');

            if ($lama !== (string) $value) {
                $perubahan[] = $labels[$key].': '.($lama === '' ? '(kosong)' : $lama).' → '.((string) $value === '' ? '(kosong)' : $value);
            }

            Setting::simpan($key, $value);
        }

        if ($perubahan) {
            AktivitasLog::catat('pengaturan.ubah', 'Pengaturan diubah. '.implode('; ', $perubahan).'.');
        }

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}