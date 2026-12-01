<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();
        $password = Hash::make('password123');

        $users = [['name' => 'PT Maju Jaya (Perusahaan)', 'username' => 'perusahaan', 'role' => 'perusahaan', 'is_active' => true], ['name' => 'Admin HR', 'username' => 'adminhr', 'role' => 'admin_hr', 'is_active' => true], ['name' => 'Budi Santoso', 'username' => 'karyawan', 'role' => 'karyawan', 'is_active' => true], ['name' => 'Akun Nonaktif', 'username' => 'nonaktif', 'role' => 'karyawan', 'is_active' => false]];

        foreach ($users as $u) {
            DB::table('users')->updateOrInsert(['username' => $u['username']], $u + ['password' => $password, 'created_at' => $now, 'updated_at' => $now]);
        }
    }
}
