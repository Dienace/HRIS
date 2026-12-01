<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DivisiJabatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $divisis = [['kode' => 'HRD', 'nama' => 'Human Resource', 'deskripsi' => 'Divisi sumber daya manusia'], ['kode' => 'IT', 'nama' => 'Teknologi Informasi', 'deskripsi' => 'Divisi pengembangan dan infrastruktur IT'], ['kode' => 'FIN', 'nama' => 'Keuangan', 'deskripsi' => 'Divisi keuangan dan akuntansi']];

        foreach ($divisis as $d) {
            DB::table('divisis')->updateOrInsert(['kode' => $d['kode']], $d + ['is_active' => true, 'created_at' => $now, 'updated_at' => $now]);
        }

        $divisiId = DB::table('divisis')->pluck('id', 'kode');

        $jabatans = [['divisi' => 'HRD', 'kode' => 'HRD-MGR', 'nama' => 'Manager HRD', 'gaji_pokok' => 12000000, 'tunjangan' => 2000000, 'tarif_lembur_per_jam' => 75000], ['divisi' => 'HRD', 'kode' => 'HRD-STF', 'nama' => 'Staff HRD', 'gaji_pokok' => 6000000, 'tunjangan' => 500000, 'tarif_lembur_per_jam' => 40000], ['divisi' => 'IT', 'kode' => 'IT-DEV', 'nama' => 'Software Developer', 'gaji_pokok' => 9000000, 'tunjangan' => 1000000, 'tarif_lembur_per_jam' => 55000], ['divisi' => 'FIN', 'kode' => 'FIN-ACC', 'nama' => 'Akuntan', 'gaji_pokok' => 7000000, 'tunjangan' => 750000, 'tarif_lembur_per_jam' => 45000]];

        foreach ($jabatans as $j) {
            $divisi = $j['divisi'];
            unset($j['divisi']);

            DB::table('jabatans')->updateOrInsert(
                ['kode' => $j['kode']],
                $j + [
                    'divisi_id' => $divisiId[$divisi],
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            );
        }
    }
}
