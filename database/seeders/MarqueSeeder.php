<?php

namespace Database\Seeders;

use App\Models\Marque;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MarqueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
    {
        Marque::create([
            'Nom' => 'HP',
        ]);

        Marque::create([
            'Nom' => 'Dell',
        ]);

        Marque::create([
            'Nom' => 'Lenovo',
        ]);

        Marque::create([
            'Nom' => 'Asus',
        ]);

        Marque::create([
            'Nom' => 'Apple',
        ]);
    }
}
