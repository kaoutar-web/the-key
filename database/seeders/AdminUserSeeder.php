<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Administrateur',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('Admin123'), 
            'is_admin' => true
        ]);
        
        // Optionnel : créer d'autres utilisateurs test
        User::factory()->count(5)->create();
    }
}