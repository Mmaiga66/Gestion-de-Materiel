<?php

namespace Database\Seeders;

use App\Models\Materiel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MaterielSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Materiel::create([
            
                'Type_id' => 1,
                'id_categorie' => 1,
                'Marque' => 'HP',
                'Model' => 'EliteBook 840',
                'Num_serie' => 'HP-840-001',
                'Date_acquisition' => '2024-01-15',
                'Etats' => 'Neuf',
                'Status' => 'Disponible',
            
            ]);

         Materiel::create([    
            
                'Type_id' => 1,
                'id_categorie' => 1,
                'Marque' => 'Dell',
                'Model' => 'Latitude 5420',
                'Num_serie' => 'DELL-5420-002',
                'Date_acquisition' => '2023-11-10',
                'Etats' => 'Arrivage',
                'Status' => 'Disponible',
            

            ]);
         Materiel::create([    
            
                'Type_id' => 2,
                'id_categorie' => 2,
                'Marque' => 'HP',
                'Model' => 'LaserJet Pro',
                'Num_serie' => 'HP-LJ-003',
                'Date_acquisition' => '2022-05-20',
                'Etats' => 'Neuf',
                'Status' => 'En cours',
            
            ]);
         Materiel::create([    
            
                'Type_id' => 3,
                'id_categorie' => 3,
                'Marque' => 'Cisco',
                'Model' => 'RV340',
                'Num_serie' => 'CISCO-004',
                'Date_acquisition' => '2023-08-01',
                'Etats' => 'Neuf',
                'Status' => 'Disponible',
            
        ]);
    }
}
