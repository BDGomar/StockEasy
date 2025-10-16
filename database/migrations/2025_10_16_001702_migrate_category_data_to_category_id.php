<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Migrer les données de l'ancienne colonne 'category' vers 'category_id'
        $products = DB::table('products')->whereNotNull('category')->where('category', '!=', '')->get();
        
        foreach ($products as $product) {
            $category = DB::table('categories')->where('name', $product->category)->first();
            if ($category) {
                DB::table('products')
                    ->where('id', $product->id)
                    ->update(['category_id' => $category->id]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Restaurer les données de category_id vers category (si nécessaire)
        $products = DB::table('products')->whereNotNull('category_id')->get();
        
        foreach ($products as $product) {
            $category = DB::table('categories')->where('id', $product->category_id)->first();
            if ($category) {
                DB::table('products')
                    ->where('id', $product->id)
                    ->update(['category' => $category->name]);
            }
        }
    }
};
