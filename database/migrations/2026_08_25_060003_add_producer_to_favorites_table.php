<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('favorites', function (Blueprint $table) {
            // Ajout d'un favoris sur un producteur (en plus des produits)
            $table->foreignId('producer_profile_id')
                ->nullable()
                ->after('product_id')
                ->constrained('producer_profiles')
                ->nullOnDelete();

            // La contrainte unique existante (user_id, product_id) reste valide
            // On supprime l'ancienne et on ajoute une contrainte partielle via DB si besoin
        });
    }

    public function down(): void
    {
        Schema::table('favorites', function (Blueprint $table) {
            $table->dropForeign(['producer_profile_id']);
            $table->dropColumn('producer_profile_id');
        });
    }
};
