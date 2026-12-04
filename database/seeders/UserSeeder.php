<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@laundry.test'],
            [
                'name' => 'Administrator',
                'password' => 'Admin12345!',
                'role' => 'admin',
            ]
        );

        // Akun Kasir
        User::updateOrCreate(
            ['email' => 'kasir@laundry.test'],
            [
                'name' => 'Kasir Laundry',
                'password' => 'Kasir12345!',
                'role' => 'kasir',
            ]
        );
    }
}
