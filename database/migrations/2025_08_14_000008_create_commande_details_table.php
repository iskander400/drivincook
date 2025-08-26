<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('commande_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commande_id')->constrained()->onDelete('cascade');
            $table->foreignId('produit_id')->constrained()->onDelete('cascade');
            $table->integer('quantite');
            $table->decimal('prix_unitaire', 8, 2);
            $table->decimal('prix_total', 10, 2);
            $table->enum('source', ['drivncook', 'libre']); // pour le contrôle 80/20
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('commande_details');
    }
};