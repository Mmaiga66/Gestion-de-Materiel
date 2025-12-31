<?php

namespace Database\Seeders;

use App\Models\Models;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class ModelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Models::create([
            'Nom' => 'EliteBook 840',
        ]);
        Models::create([
            'Nom' => 'Latitude 5420',
        ]);
        Models::create([
            'Nom' => 'ThinkPad T14',
        ]);
        Models::create([
            'Nom' => 'MacBook Pro M1',
        ]);
        Models::create([
            'Nom' => 'ZenBook 14',
        ]);
    }
}
