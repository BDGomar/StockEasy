<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'ÉCLAIRAGE',
                'description' => 'Lampes, spots, plaques lumineuses',
                'color' => '#FFD700',
                'is_active' => true
            ],
            [
                'name' => 'ÉNERGIE & ALIMENTATION',
                'description' => 'Batteries, régulateurs, convertisseurs, piles',
                'color' => '#FF6B35',
                'is_active' => true
            ],
            [
                'name' => 'VENTILATION & CLIMATISATION',
                'description' => 'Ventilateurs, accessoires pour climatiseur',
                'color' => '#4ECDC4',
                'is_active' => true
            ],
            [
                'name' => 'CÂBLAGE & CONNEXION ÉLECTRIQUE',
                'description' => 'Câbles, connecteurs, prises, accessoires de fixation',
                'color' => '#45B7D1',
                'is_active' => true
            ],
            [
                'name' => 'AUDIO-VIDÉO & TÉLÉCOMMUNICATION',
                'description' => 'Téléviseurs, accessoires TV, microphones',
                'color' => '#96CEB4',
                'is_active' => true
            ],
            [
                'name' => 'COMPOSANTS & PETIT MATÉRIEL ÉLECTRIQUE',
                'description' => 'Amplificateurs, interrupteurs, supports',
                'color' => '#FECA57',
                'is_active' => true
            ],
            [
                'name' => 'PANNEAUX SOLAIRES',
                'description' => 'Plaques solaires de différentes puissances',
                'color' => '#FF9FF3',
                'is_active' => true
            ],
            [
                'name' => 'DIVERS & FOURNITURES',
                'description' => 'Bâches, sacs, consommables, outils',
                'color' => '#54A0FF',
                'is_active' => true
            ]
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }
    }
}