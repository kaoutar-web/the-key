<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class PropertiesTableSeeder extends Seeder
{
    public function run()
    {
        // Désactiver les contraintes de clé étrangère
        Schema::disableForeignKeyConstraints();

        // Supprimer les données existantes
        Property::truncate();

        // Réactiver les contraintes de clé étrangère
        Schema::enableForeignKeyConstraints();

        // Ajouter des données de test
        Property::create([
            'title' => 'immeuble moderne',
            'description' => 'Un magnifique immeuble moderne avec piscine, située dans un quartier calme et classe.',
            'bedrooms' => 5,
            'price' => 2500000,
            'location' => 'casa blanca',
            'photo' => 'immeuble.jpeg',
            'interior_photos' => json_encode(['image1.jpeg' , 'image2.jpeg', 'image3.jpeg','image4.jpeg','image5.jpeg']), 
            'type' => 'À vendre',
            'lat' => 31.629472,
            'lng' => -7.981084,
        ]);

        Property::create([
            'title' => 'Appartement de luxe en centre-ville',
            'description' => 'Un appartement spacieux et moderne en plein cœur de RABAT.',
            'bedrooms' => 5,
            'price' => 25000.00,
            'location' => 'RABAT',
            'photo' => 'immeuble2.jpeg',
            'interior_photos' => json_encode(['img1.jpeg' , 'img2.jpeg', 'img3.jpeg','img4.jpeg','img5.jpeg']),
            'type' => 'À louer',
            'lat' => 33.573110,
            'lng' => -7.589843,
        ]);

        Property::create([
            'title' => 'Riad traditionnel à Fès',
            'description' => 'Un riad traditionnel marocain avec cour intérieure et jardin.',
            'bedrooms' => 7,
            'price' => 120000.00,
            'location' => 'Fès',
            'photo' => 'riyade.jpeg',
            'interior_photos' => json_encode(['riyad1.jpeg' , 'riyad2.jpeg', 'riyad3.jpeg','riyad4.jpeg','riyad5.jpeg','riyad6.jpeg','riyad7.jpeg']),
            'type' => 'À louer',
            'lat' => 34.018125,
            'lng' => -5.007845,
        ]);

        Property::create([
            'title' => 'Maison de campagne avec vue sur les montagnes',
            'description' => 'Une maison de campagne paisible avec une vue imprenable ',
            'bedrooms' => 7,
            'price' => 18000.00,
            'location' => 'Ourika',
            'photo' => 'maison traditionelle.jpeg',
            'interior_photos' => json_encode(['village.jpeg' , 'village2.jpeg', 'village3.jpeg','village4.jpeg','village5.jpeg','villlage6.jpeg','village7.jpeg']),
            'type' => 'À louer',
            'lat' => 31.407000,
            'lng' => -7.860000,
        ]);

        Property::create([
            'title' => 'villa avec une touche marocaine',
            'description' => 'Une villa marocaine traditionnele, idéal pour les gens qui aimme tous ce qu il eat traditionelle et belle.',
            'bedrooms' => 7 ,
            'price' => 50000.00,
            'location' => 'Beni Mellal',
            'photo' => 'villa marocaine.png',
            'interior_photos' => json_encode(['salon1.jpeg' , 'salon2.jpeg', 'salon3.jpeg','salon4.jpeg','salon5.jpeg','salon6.jpeg','salon7.jpeg']),
            'type' => 'À vendre',
            'lat' => 34.020882,
            'lng' => -6.841650,
        ]);
        Property::create([
            'title' => ' maison de luxe avec une grande jardin',
            'description' => 'maison pour les jeunes couples les fammile et les gent qui aiment la tranquilité,et la modernité.',
       
            'bedrooms' => 11,
            'price' => 50000.00,
            'location' => 'Tanger',
            'photo' => 'petite maison de luxe.png',
            'interior_photos' => json_encode(['luxe1.jpeg' , 'luxe2.jpeg', 'luxe3.jpeg','luxe4.jpeg','luxe5.jpeg','luxe6.jpeg','luxe7.jpeg','luxe8.jpeg','luxe9.jpeg','luxe10.jpeg','luxe11.jpeg']),

            'type' => 'À vendre',
            'lat' => 34.020882,
            'lng' => -6.841650,
        ]);
        Property::create([
            'title' => 'villa de luxe',
            'description' => 'Une villa moderne et luxueuse, idéal pour les familles Située dans un cadre paisible.',
            'bedrooms' => 13,
            'price' => 50000.00,
            'location' => 'Oujda',
            'photo' => 'villa de luxe.jpeg',
            'interior_photos' => json_encode(['moderne1.jpeg' , 'moderne2.jpeg', 'moderne3.jpeg','moderne4.jpeg','moderne5.jpeg','moderne6.jpeg','moderne7.jpeg','moderne8.jpeg','moderne9.jpeg','moderne10.jpeg','moderne11.jpeg','moderne13.jpeg','moderne14.jpeg']),
            'type' => 'À vendre',
        
            'lat' => 34.020882,
            'lng' => -6.841650,
        ]);
        Property::create([
            'title' => 'grande villa avec un piscine',
            'description' => 'Une villa moderne avec piscine, située dans un quartier calme et classe.',
            'bedrooms' => 13,
            'price' => 50000.00,
            'location' => 'Marrakech',
            'photo' => 'grande villa.png',
            'interior_photos' => json_encode(['piscine1.jpeg' , 'piscine2.jpeg', 'piscine3.jpeg','piscine4.jpeg','piscine5.jpeg','piscine6.jpeg','piscine7.jpeg','piscine8.jpeg','piscine9.jpeg','piscine10.jpeg','piscine11.jpeg','piscine12.jpeg','piscine13.jpeg']),

            'type' => 'À louer',
            'lat' => 34.020882,
            'lng' => -6.841650,
        ]);
        Property::create([
            'title' => ' villa ',
            'description' => ' villa moderne, située dans un quartier calme et classe.',
            'bedrooms' => 14,
            'price' => 50000.00,
            'location' => 'houssima',
            'photo' => 'autre villa.jpeg',
            'interior_photos' => json_encode(['calme.jpeg' , 'calmee.jpeg', 'calme1.jpeg','calme2.jpeg','calme3.jpeg','calme4.jpeg','calme5.jpeg','calme6.jpeg','calme7.jpeg','calme8.jpeg','calme9.jpeg','calme10.jpeg','calme11.jpeg','calme12.jpeg']),

            'type' => 'À vendre',
            'lat' => 34.020882,
            'lng' => -6.841650,
        ]);
        Property::create([
            'title' => ' villa traditionelle',
            'description' => 'Une villa traditionelle  .',
            'bedrooms' => 10,
            'price' => 50000.00,
            'location' => 'Nador',
            'photo' => 'villa traditionelle.jpeg',
            'interior_photos' => json_encode(['traditionelle1.jpeg' , 'traditionelle2.jpeg', 'traditionelle3.jpeg','traditionelle4.jpeg','traditionelle5.jpeg','traditionelle6.jpeg','traditionelle7.jpeg','traditionelle8.jpeg','traditionelle9.jpeg','traditionelle10.jpeg']),

            'type' => 'À vendre',
            'lat' => 34.020882,
            'lng' => -6.841650,
        ]);
        Property::create([
            'title' => 'grande maison avec le bois',
            'description' => 'Une villa moderne avec piscine, située dans un quartier calme et classe.',
            'bedrooms' => 12,
            'price' => 40000.00,
            'location' => 'Ifrane',
            'photo' => 'Casas de campo modernas.jpeg',
            'interior_photos' => json_encode(['bois1.jpeg' , 'bois2.jpeg', 'bois3.jpeg','bois4.jpeg','bois5.jpeg','bois6.jpeg','bois7.jpeg','bois8.jpeg','bois9.jpeg','bois10.jpeg','bois11.jpeg','bois12.jpeg',]),

            'type' => 'À louer',
            'lat' => 34.020882,
            'lng' => -6.841650,
        ]);
        Property::create([
            'title' => ' Villa Moderne',
            'description' => 'Une villa moderne avec piscine et jardin dans la montagne , idéale pour les familles qui aime le calme.',
            'bedrooms' => 5,
            'price' => 1000000.00,
            'location' => 'Agadir',
            'photo' => 'atlasvilla.png', // Assurez-vous que cette image existe dans le dossier public/image
            'interior_photos' => json_encode(['montagne1.jpeg', 'montagne2.jpeg', 'montagne3.jpeg','montagne4.jpeg','montagne10.jpeg','montagne11.jpeg','montagne12.jpeg','montagne13.jpeg','montagne14.jpeg']), 
            'type' => 'À louer',
            'lat' => 30.427755,
            'lng' => -9.598107,
        ]);
    }
}