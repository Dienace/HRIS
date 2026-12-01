<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KaryawanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan data yang dibutuhkan sudah ada (aman dijalankan berulang)
        $this->call([
            DivisiJabatanSeeder::class,
            UserSeeder::class,
        ]);

        $now = now();

        $divisiId  = DB::table('divisis')->pluck('id', 'kode');
        $jabatanId = DB::table('jabatans')->pluck('id', 'kode');
        $userId    = DB::table('users')->pluck('id', 'username');

        if (! $userId->has('karyawan')) {
            throw new \RuntimeException(
                "User 'karyawan' tidak ditemukan. Pastikan migration users sudah memakai kolom 'username' lalu jalankan: php artisan migrate:fresh --seed"
            );
        }

        $karyawans = [
            [
                'user_id'       => $userId['karyawan'],      // terhubung ke akun role karyawan
                'divisi'        => 'IT',
                'jabatan'       => 'IT-DEV',
                'nik'           => 'EMP-0001',
                'kode_karyawan' => 'KRY0001',
                'nama_lengkap'  => 'Budi Santoso',
                'email'         => 'budi@example.com',
                'no_telepon'    => '081200000001',
                'jenis_kelamin' => 'L',
                'tempat_lahir'  => 'Bandung',
                'tanggal_lahir' => '1995-03-12',
                'alamat'        => 'Padalarang, Kab. Bandung Barat',
                'tanggal_masuk' => '2023-01-02',
                'status_kerja'  => 'tetap',
            ],
            [
                'user_id'       => null,
                'divisi'        => 'HRD',
                'jabatan'       => 'HRD-STF',
                'nik'           => 'EMP-0002',
                'kode_karyawan' => 'KRY0002',
                'nama_lengkap'  => 'Siti Aminah',
                'email'         => 'siti@example.com',
                'no_telepon'    => '081200000002',
                'jenis_kelamin' => 'P',
                'tempat_lahir'  => 'Cimahi',
                'tanggal_lahir' => '1997-07-21',
                'alamat'        => 'Cimahi, Jawa Barat',
                'tanggal_masuk' => '2023-06-15',
                'status_kerja'  => 'kontrak',
            ],
            [
                'user_id'       => null,
                'divisi'        => 'FIN',
                'jabatan'       => 'FIN-ACC',
                'nik'           => 'EMP-0003',
                'kode_karyawan' => 'KRY0003',
                'nama_lengkap'  => 'Andi Pratama',
                'email'         => 'andi@example.com',
                'no_telepon'    => '081200000003',
                'jenis_kelamin' => 'L',
                'tempat_lahir'  => 'Bandung',
                'tanggal_lahir' => '1993-11-05',
                'alamat'        => 'Bandung, Jawa Barat',
                'tanggal_masuk' => '2022-09-01',
                'status_kerja'  => 'tetap',
            ],
        ];

        foreach ($karyawans as $k) {
            $divisi  = $k['divisi'];
            $jabatan = $k['jabatan'];
            unset($k['divisi'], $k['jabatan']);

            DB::table('karyawans')->updateOrInsert(
                ['nik' => $k['nik']],
                $k + [
                    'divisi_id'       => $divisiId[$divisi],
                    'jabatan_id'      => $jabatanId[$jabatan],
                    'status'          => 'aktif',
                    'wajah_terdaftar' => false, // diisi saat registrasi wajah
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ]
            );
        }
    }
}
