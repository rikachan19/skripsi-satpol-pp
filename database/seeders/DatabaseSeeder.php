<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'nama' => 'Komandan Admin',
            'nip' => '123456789',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        User::create([
            'nama' => 'Petugas Lapangan 1',
            'nip' => '987654321',
            'password' => bcrypt('password'),
            'role' => 'petugas',
        ]);
    }
}
