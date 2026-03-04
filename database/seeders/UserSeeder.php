<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ADMIN (ID 1)
        User::firstOrCreate(
            ['email' => 'admin@cdci.com'],
            [
                'name'     => 'Administrador',
                'password' => Hash::make('Admin@123'),
                'role_id'  => 1, // Corresponde ao ID 1 no RoleSeeder
            ]
        );

        // USER (ID 2)
        User::firstOrCreate(
            ['email' => 'usuario@cdci.com'],
            [
                'name'     => 'Usuário Comum',
                'password' => Hash::make('Usuario@123'),
                'role_id'  => 2, // Corresponde ao ID 2 no RoleSeeder
            ]
        );
        
    }
}