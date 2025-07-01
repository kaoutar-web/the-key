<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Création de l'utilisateur admin
        User::create([
            'name' => 'Administrateur',
            'email' => 'admin@example.com',
            'password' => Hash::make('Admin123'), // Mot de passe sécurisé
            'is_admin' => true, // Champ pour identifier les admins
            'email_verified_at' => now(), // Email vérifié
        ]);

        // Création d'un utilisateur test standard (optionnel)
        User::create([
            'name' => 'Utilisateur Test',
            'email' => 'user@example.com',
            'password' => Hash::make('User123'),
            'is_admin' => false,
            'email_verified_at' => now(),
        ]);

        // Si vous voulez utiliser des factories pour générer des faux utilisateurs
        // User::factory(10)->create();
    }
}