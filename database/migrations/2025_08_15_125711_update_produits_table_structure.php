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
        Schema::table('produits', function (Blueprint $table) {
            // Add new columns needed for the interface
            $table->string('reference')->unique()->after('nom');
            $table->string('image')->nullable()->after('description');
            
            // Rename 'type' to 'categorie' and update enum values
            $table->enum('categorie', ['entree', 'plat', 'dessert', 'boisson', 'ingredient'])->after('image');
            $table->dropColumn('type');
            
            // Rename 'unite' to 'unite_mesure'
            $table->renameColumn('unite', 'unite_mesure');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            $table->dropColumn(['reference', 'image', 'categorie']);
            $table->enum('type', ['ingredient', 'plat_prepare', 'boisson'])->after('description');
            $table->renameColumn('unite_mesure', 'unite');
        });
    }
};
