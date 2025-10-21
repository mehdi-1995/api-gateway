<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'name' => 'Users Service',
                'base_url' => 'http://users-service.test/api',
                'prefix' => 'users',
            ],
            [
                'name' => 'Products Service',
                'base_url' => 'http://products-service.test/api',
                'prefix' => 'products',
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
