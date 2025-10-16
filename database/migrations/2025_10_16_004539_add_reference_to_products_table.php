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
        Schema::table('products', function (Blueprint $table) {
            // Ajouter la colonne référence
            $table->string('reference')->nullable()->after('name');
            
            // Ajouter un index pour améliorer les performances de recherche
            $table->index('reference');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Supprimer l'index et la colonne référence
            $table->dropIndex(['reference']);
            $table->dropColumn('reference');
        });
    }
};
