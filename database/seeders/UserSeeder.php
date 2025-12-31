<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'admin']);
        $user1 = User::firstOrcreate(
            [
                'email' =>'admin@gmail.com',
                'name' => 'admin',
                'matricule' => 'MAT000001H',
                'password' =>Hash::make('admin')
            ]
            );//
        //    if (!$user1->hasRole('admin')) {
        // }
        $user1->assignRole('admin');

        Role::firstOrcreate(['name'=>'gestionnaire']);
        $user2 = User::firstOrcreate([
            'email' => 'gestion@gmail.com',
            'name' => 'gestionnaire',
            'matricule' => 'MAT000002F',
            'password' => Hash::make('gestionnaire')
        ]);
        // if (!$user2->hasRole('gestionnaire')){
            
        // }
$user2 ->assignRole('gestionnaire');
        Role::firstOrcreate(['name'=>'employer']);
        $user3 = User::firstOrcreate([
            'email' => 'employer@gmail.com',
            'name' => 'employer',
            'matricule' => 'MAT000003H',
            'password' => Hash::make('employer')
        ]);
        // if(!$user3->hasRole('employer')){
        // }
        $user3-> assignRole('employer');
    }
}

