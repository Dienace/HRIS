<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\DivisiJabatanSeeder;
use Database\Seeders\KaryawanSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([DivisiJabatanSeeder::class, UserSeeder::class, KaryawanSeeder::class]);
    }
}
