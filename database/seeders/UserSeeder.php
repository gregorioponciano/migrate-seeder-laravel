<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                // Usuário administrador
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@loja.com',
            'password' => Hash::make('senha123'),

        ]);

        // Cliente exemplo
        User::create([
            'name' => 'João Silva',
            'email' => 'cliente@email.com',
            'password' => Hash::make('senha123'),
        ]);
    }
}