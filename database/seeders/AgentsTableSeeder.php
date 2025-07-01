<?php
namespace Database\Seeders;

use App\Models\Agent;
use App\Models\House;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AgentsTableSeeder extends Seeder
{
    public function run()
    {
        // Désactiver les contraintes de clé étrangère
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Supprimer les données existantes
        Agent::truncate();
        House::truncate();

        // Réactiver les contraintes de clé étrangère
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Ajouter des agents avec des maisons associées
        $agents = [
            [
                'name' => 'Ahmed El-Mansouri',
                'phone' => '+212661234567',
                'email' => 'ahmed.mansouri@example.com',
                'photo' => 'agent1.png',
                'bio' => 'Ahmed est un agent expérimenté dans l\'immobilier avec plus de 10 ans de service.',
                'houses' => [
                    [ 'title' => '','photo' => 'immeuble.jpeg'],
                    [ 'title' => '','photo' => 'immeuble2.jpeg'],
                ]
            ],
            [
                'name' => 'Fatima Zahra Idrissi',
                'phone' => '+212676543210',
                'email' => 'fatima.idrissi@example.com',
                'photo' => 'agent2.png',
                'bio' => 'Fatima est spécialisée dans les propriétés haut de gamme et la vente de maisons de luxe.',
                'houses' => [
                    [ 'title' => '','photo' => 'maison traditionelle.jpeg'],
                    ['title' => '', 'photo' => 'riyade.jpeg'],
                ]
            ],
            [
                'name' => 'Youssef Benhamou',
                'phone' => '+212612345678',
                'email' => 'youssef.benhamou@example.com',
                'photo' => 'agent3.png',
                'bio' => 'Youssef se spécialise dans les maisons modernes et les projets immobiliers de grande envergure.',
                'houses' => [
                    [ 'title' => '','photo' => 'villa marocaine.png'],
                    [ 'title' => '','photo' => 'petite maison de luxe.png'],
                ]
            ],
            [
                'name' => 'Khadija Benjelloun',
                'phone' => '+212635678901',
                'email' => 'khadija.benjelloun@example.com',
                'photo' => 'agent4.png',
                'bio' => 'Khadija est une experte en propriétés de luxe, avec un goût prononcé pour les maisons contemporaines.',
                'houses' => [
                    [  'title' => '','photo' => '	villa de luxe.jpeg'],
                    [ 'title' => '','photo' => 'grande villa.png'],
                ]
            ],
            [
                'name' => 'Karim Jabrane',
                'phone' => '+212691234567',
                'email' => 'karim.jabrane@example.com',
                'photo' => 'agent5.png',
                'bio' => 'Karim est passionné par les propriétés rurales et les maisons traditionnelles marocaines.',
                'houses' => [
                    [ 'title' => '',  'photo' => 'autre villa.jpeg'],
                    [ 'title' => '',  'photo' => 'villa traditionelle.jpeg'],
                ]
            ],
            [
                'name' => 'Adil Yahua',
                'phone' => '+212691234567',
                'email' => 'adil.yahua@example.com',
                'photo' => 'agent6.png',
                'bio' => 'Adil est passionné par les propriétés rurales et les maisons traditionnelles marocaines.',
                'houses' => [
                    [   'title' => '', 'photo' => 'Casas de campo modernas.jpeg'],
                    [  'title' => '', 'photo' => 'atlasvilla.png'],
                ]
            ]
        ];

        foreach ($agents as $data) {
            $agent = Agent::create([
                'name' => $data['name'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'photo' => $data['photo'],
                'bio' => $data['bio'],
            ]);

            // Associer les maisons à l'agent
            foreach ($data['houses'] as $houseData) {
                House::create([
                    'title' => $houseData['title'],
                    'photo' => $houseData['photo'],
                    'agent_id' => $agent->id, // Lien avec l'agent
                ]);
            }
        }
    }
}