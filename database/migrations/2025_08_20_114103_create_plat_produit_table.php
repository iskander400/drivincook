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
        Schema::create('plat_produit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plat_id')->constrained()->onDelete('cascade');
            $table->foreignId('produit_id')->constrained()->onDelete('cascade');
            $table->decimal('quantite_requise', 8, 3)->default(1); // Quantité de produit nécessaire pour ce plat
            $table->timestamps();
            
            $table->unique(['plat_id', 'produit_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plat_produit');
    }
};
