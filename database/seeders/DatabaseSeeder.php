<?php

namespace Database\Seeders;

use App\Models\KategoriMobil;
use App\Models\Merek;
use App\Models\Pengaturan;
use App\Models\StatusMobil;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Master Status Mobil (wajib sesuai siklus di proposal)
        $statuses = [
            ['kode' => 'baru_masuk', 'nama_status' => 'Baru Masuk', 'urutan' => 1],
            ['kode' => 'dalam_servis', 'nama_status' => 'Dalam Servis', 'urutan' => 2],
            ['kode' => 'siap_dipasarkan', 'nama_status' => 'Siap Dipasarkan', 'urutan' => 3],
            ['kode' => 'terjual', 'nama_status' => 'Terjual', 'urutan' => 4],
        ];
        foreach ($statuses as $status) {
            StatusMobil::updateOrCreate(['kode' => $status['kode']], $status);
        }

        // 2. Master Merek Awal
        $mereks = ['Toyota', 'Daihatsu', 'Honda', 'Mitsubishi', 'Wuling', 'Suzuki', 'Nissan', 'Hyundai'];
        foreach ($mereks as $namaMerek) {
            Merek::firstOrCreate(['nama_merek' => $namaMerek]);
        }

        // 3. Master Kategori Mobil Awal
        $kategoris = ['MPV', 'SUV', 'Hatchback', 'Sedan', 'Pick Up / Double Cabin', 'LCGC'];
        foreach ($kategoris as $namaKategori) {
            KategoriMobil::firstOrCreate(['nama_kategori' => $namaKategori]);
        }

        // 4. Akun Pengguna Awal (Pemilik & Karyawan)
        User::updateOrCreate(
            ['username' => 'pemilik'],
            [
                'nama' => 'Sanny Widjaja',
                'password' => Hash::make('password123'),
                'role' => 'pemilik',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['username' => 'karyawan'],
            [
                'nama' => 'Karyawan Bintang Jaya',
                'password' => Hash::make('password123'),
                'role' => 'karyawan',
                'is_active' => true,
            ]
        );

        // 5. Pengaturan Sistem Awal
        Pengaturan::firstOrCreate(
            ['id' => 1],
            [
                'batas_aging_stock_hari' => 30,
                'nomor_whatsapp' => '6281367999919',
                'jam_buka_wa' => '08:00:00',
                'jam_tutup_wa' => '17:00:00',
            ]
        );
    }
}