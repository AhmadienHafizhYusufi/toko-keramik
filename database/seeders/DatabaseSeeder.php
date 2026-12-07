<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@tokokeramik.test'],
            [
                'name' => 'Admin Toko Keramik',
                'role' => 'admin',
                'phone' => '081234567890',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pembeli@tokokeramik.test'],
            [
                'name' => 'Budi Santoso',
                'role' => 'customer',
                'phone' => '081298765432',
            ]
        );

        $this->call(ProductSeeder::class);
    }
}
