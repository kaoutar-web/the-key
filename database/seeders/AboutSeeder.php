<?php

namespace Database\Seeders;

use App\Models\About;
use Illuminate\Database\Seeder;

class AboutSeeder extends Seeder
{
    public function run()
    {
        About::create([
            'title' => 'ABOUT-US',
            'content' => '<strong>Destination For Comfort And Living</strong> vous ouvre les portes de l\'exception. Découvrez une sélection raffinée de <strong>maisons de luxe</strong>, <strong>villas d\'exception</strong> et <strong>riads authentiques</strong>, disponibles à la vente et à la location.',
            'image' => 'image/about.png',
            'mission' => 'Chaque propriété que nous proposons est choisie pour son cachet unique, son emplacement privilégié et son raffinement absolu.',
            'vision' => 'Devenir la référence en matière de propriétés d\'exception au Maroc.',
            'values' => 'Intégrité, Excellence, Confidentialité, Service Personnalisé',
            'quote' => 'Luxe, élégance et sérénité... votre nouvelle adresse vous attend.',
            'signature' => 'L\'équipe Destination For Comfort And Living'
        ]);
    }
}