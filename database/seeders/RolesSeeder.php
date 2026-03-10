<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rol;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Rol::firstOrCreate(
            ['nombreRol' => 'Administrador'],
            ['estado' => true]
        );

        Rol::firstOrCreate(
            ['nombreRol' => 'estudiante'],
            ['estado' => true]
        );
    }
}
