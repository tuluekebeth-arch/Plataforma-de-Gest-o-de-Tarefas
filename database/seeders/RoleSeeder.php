<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Garante que o ID 1 é Admin e o ID 2 é User
        Role::firstOrCreate(['id' => 1], ['name' => 'admin']);
        Role::firstOrCreate(['id' => 2], ['name' => 'user']);
        
        // Se precisar de um ID 3 (referenciado no seu código antigo), crie aqui:
        // Role::firstOrCreate(['id' => 3], ['name' => 'manager']);
    }
}