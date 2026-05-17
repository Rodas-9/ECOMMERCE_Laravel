<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ADMIN 1
        User::create([
            'name' => 'Admin Uno',
            'email' => 'admin1@gmail.com',
            'password' => Hash::make('cl13nt3004@'),
            'role' => 'admin',
        ]);

        // ADMIN 2
        User::create([
            'name' => 'Admin Dos',
            'email' => 'admin2@gmail.com',
            'password' => Hash::make('cl13nt3004@'),
            'role' => 'admin',
        ]);

        // CLIENTES
        User::create([
            'name' => 'Cliente Uno',
            'email' => 'cliente1@gmail.com',
            'password' => Hash::make('cl13nt3004@'),
            'role' => 'cliente',
        ]);

        User::create([
            'name' => 'Cliente Dos',
            'email' => 'cliente2@gmail.com',
            'password' => Hash::make('cl13nt3004@'),
            'role' => 'cliente',
        ]);

        User::create([
            'name' => 'Cliente Tres',
            'email' => 'cliente3@gmail.com',
            'password' => Hash::make('cl13nt3004@'),
            'role' => 'cliente',
        ]);

        User::create([
            'name' => 'Cliente Cuatro',
            'email' => 'cliente4@gmail.com',
            'password' => Hash::make('cl13nt3004@'),
            'role' => 'cliente',
        ]);
    }
}