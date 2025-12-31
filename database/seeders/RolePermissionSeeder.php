<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// use Spatie\Permission\Contracts\Role;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Commands\CreatePermission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

// use Spatie\Permission\Contracts\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // creation des roles
        $admin = Role::create([
            'name' => 'admin'
        ]);
        $gestionnaire = Role::create([
            'name' => 'gestionnaire',

        ]);
        $employer = Role::create(['name' => 'employer']);

        // CREATION DES PERMISSION(employer)
        Permission::create(['name' => 'cree-employer']);
        Permission::create(['name' => 'modifier-employer']);
        Permission::create(['name' => 'supprimer-employer']);
        Permission::create(['name' => 'voir-employer']);
        // creation des permission(materiel)
        Permission::create(['name' => 'cree-materiel']);
        Permission::create(['name' => 'modifier-materiel']);
        Permission::create(['name' => 'supprimer-materiel']);
        Permission::create(['name' => 'voir-materiel']);
        // creation des permission(categorie)
        Permission::create(['name' => 'cree-categorie']);
        Permission::create(['name' => 'modifier-categorie']);
        Permission::create(['name' => 'supprimer-categorie']);
        Permission::create(['name' => 'voir-categorie']);
        // creation des permission(affectation)
        Permission::create(['name' => 'cree-affectation']);
        Permission::create(['name' => 'modifier-affectation']);
        Permission::create(['name' => 'supprimer-affectation']);
        Permission::create(['name' => 'voir-affectation']);
        // creation des permission(demande)
        Permission::create(['name' => 'cree-demande']);
        Permission::create(['name' => 'modifier-demande']);
        Permission::create(['name' => 'supprimer-demande']);
        Permission::create(['name' => 'voir-demande']);

        // attribuer les permissions au roles
        $admin->givePermissionTo(Permission::all());
        $gestionnaire->givePermissionTo(['voir-employer', 'cree-materiel', 'modifier-materiel', 'supprimer-materiel', 'voir-materiel', 'cree-categorie', 'modifier-categorie', 'supprimer-categorie', 'voir-categorie', 'cree-affectation', 'modifier-affectation', 'supprimer-affectation', 'voir-affectation']);
        $employer->givePermissionTo(['cree-demande', 'modifier-demande', 'supprimer-demande', 'voir-demande']);

        $user = User::find(1);
        if ($user) {
            $user->assignRole('admin');
        }
    }
}
