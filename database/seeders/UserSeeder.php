<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Rol;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    
    {
        $rolAdmin = Rol::where('nombreRol', 'Administrador')->first();

        // Ensure the role exists before creating the user
        if ($rolAdmin) {
            User::create([
                'nombre' => 'Rimer Cadima',
                'email' => 'cadimaadiel@gmail.com',
                'Ci' => '8856733',
                'fechaNacimiento' => '2005-02-01',
                'password' => 'cadima12345',
                'idRol' => $rolAdmin->idRol,
                'estado' => true,
            ]);
        }
    }
}

