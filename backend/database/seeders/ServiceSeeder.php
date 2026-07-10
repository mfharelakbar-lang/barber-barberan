<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Service::create([
            'name' => 'Pangkas Rambut',
            'duration' => 60, // in minutes
            'price' => 50000.00,
            'description' => 'Potong rambut pria premium, sudah termasuk cuci dan pijat kepala ringan.',
        ]);

        Service::create([
            'name' => 'Hair Coloring',
            'duration' => 120, // in minutes
            'price' => 150000.00,
            'description' => 'Pewarnaan rambut profesional menggunakan cat rambut premium berkualitas tinggi.',
        ]);
    }
}
