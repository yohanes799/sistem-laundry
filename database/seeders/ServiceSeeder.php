<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        Service::updateOrCreate(
            ['name' => 'Cuci Reguler'],
            [
                'price_per_kg' => 7000,
                'duration_days' => 3,
                'is_active' => true,
            ]
        );

        Service::updateOrCreate(
            ['name' => 'Cuci Express'],
            [
                'price_per_kg' => 12000,
                'duration_days' => 1,
                'is_active' => true,
            ]
        );

        Service::updateOrCreate(
            ['name' => 'Setrika'],
            [
                'price_per_kg' => 5000,
                'duration_days' => 2,
                'is_active' => true,
            ]
        );
    }
}
