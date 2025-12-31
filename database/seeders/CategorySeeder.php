<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Categorie;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Categorie::create([
            'Nom' => 'Ordinateur',
            'description' => 'PC et ordinateurs portables',
            'id_type' => 1,

        ]);

        Categorie::create([
            'Nom' => 'Imprimante',
            'description' => 'Impression et scan',
            'id_type' => 2,

        ]);

        Categorie::create([
            'Nom' => 'Routeur',
            'description' => 'Équipements réseau',
            'id_type' => 3,

        ]);

        Categorie::create([
            'Nom' => 'Caméra',
            'description' => 'Sécurité et surveillance',
            'id_type' => 4,

        ]);
        
    }
}
