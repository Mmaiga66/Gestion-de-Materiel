<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Type;
use Illuminate\Support\Facades\DB;

class TypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Type::create([
            'Nom' => 'Informatique',
        ]);

        Type::create([
            'Nom' => 'Bureautique',
        ]);

        Type::create([
            'Nom' => 'Reseau',
        ]);

        Type::create([
            'Nom' => 'Sécurité',
        ]);
        
        Type::create([
            'Nom' => 'Mobilier',
        ]);
    }
}
