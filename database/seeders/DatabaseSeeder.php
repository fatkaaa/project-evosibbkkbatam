<?php

namespace Database\Seeders;

use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        // === Create Admin Users ===
        for ($i = 1; $i <= 2; $i++) {
            User::create([
                'name' => "Admin $i",
                'email' => "admin$i@gmail.com",
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]);
        }

        // === Create Voters ===
        for ($i = 51; $i <= 100; $i++) {
            User::create([
                'name' => "Voter $i",
                'nip' => "1980010120000310" . str_pad($i, 2, '0', STR_PAD_LEFT),
                'password' => bcrypt('password'),
                'role' => 'voter',
            ]);
        }
    }
}
