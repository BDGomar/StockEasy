<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer une catégorie de test si elle n'existe pas
        $category = Category::firstOrCreate(
            ['name' => 'Test'],
            [
                'description' => 'Catégorie de test pour les produits',
                'color' => '#007bff',
                'is_active' => true
            ]
        );

        // Créer 30 produits de test
        $products = [];
        for ($i = 1; $i <= 30; $i++) {
            $products[] = [
                'name' => 'Produit Test ' . $i,
                'reference' => 'TEST' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'category_id' => $category->id,
                'quantity' => rand(10, 200),
                'price' => rand(1000, 50000),
            ];
        }

        foreach ($products as $productData) {
            Product::firstOrCreate(
                ['name' => $productData['name']],
                $productData
            );
        }

        $this->command->info('30 produits de test créés avec succès !');
    }
}