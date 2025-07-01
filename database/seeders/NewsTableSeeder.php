<?php
namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsTableSeeder extends Seeder
{
    public function run()
    {
        // Supprimer les données existantes (optionnel)
        News::truncate();

        // Ajouter des données de test
        News::create([
            'title' => 'Maison moderne avec terrasse',
            'description' => '',
            'photo' => 'maison1.jpg',
        ]);

        News::create([
            'title' => ' Immeuble résidentiel moderne',
            'description' => '',
            'photo' => 'appartement1.jpg',
        ]);

        News::create([
            'title' => 'Riad Traditionnel Marocain',
            'description' => '',
            'photo' => 'villa1.jpg',
        ]);

        News::create([
            'title' => 'Maison traditionnelle',
            'description' => '',
            'photo' => 'maison2.jpg',
        ]);

        News::create([
            'title' => 'Résidence moderne',
            'description' => '',
            'photo' => 'studio1.jpg',
        ]);

        News::create([
            'title' => 'Villa de luxe avec piscine',
            'description' => '',
            'photo' => 'chalet1.jpg',
        ]);
    }
}
