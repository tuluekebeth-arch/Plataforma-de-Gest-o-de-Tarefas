<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
    
        $this->call(RoleSeeder::class);

        $this->call(UserSeeder::class);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'), // ou Hash::make()
            'role_id' => 2, 
        ]);

        User::factory(10)->create([
            'role_id' => 2 // Define todos os aleatórios como 'user' comum
        ]);
    }
}