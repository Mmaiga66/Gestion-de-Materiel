<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\Type;
use App\Models\User;
use Spatie\Permission\Models\Role;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Role::firstOrCreate(['name' => 'admin']);
        // Appel du seeder personnalisé


        // User::factory(10)->create();

        // Type de Catégorie
        // Type::create([
        //     'Nom' => 'Electronique',
        // ]);
        // Type::create([
        //     'Nom' => 'Informatique',
        // ]);

        // Categorie
        // Categorie::create([
        //     'Nom' => 'Chargeur',
        //     'description' => 'Lorem Ipsum',
        //     'id_type' => 1,
        // ]);
        // Categorie::create([
        //     'Nom' => 'Téléphone',
        //     'description' => 'Lorem Ipsum',
        //     'id_type' => 2,
        // ]);



        $this->call([
            RolePermissionSeeder::class,
            UserSeeder::class,
            TypeSeeder::class,
            CategorySeeder::class,
            MarqueSeeder::class,
            ModelSeeder::class,
            MaterielSeeder::class,
        ]);
    }
}
