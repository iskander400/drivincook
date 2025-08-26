<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entrepot_id')->constrained()->onDelete('cascade');
            $table->foreignId('produit_id')->constrained()->onDelete('cascade');
            $table->integer('quantite_disponible')->default(0);
            $table->integer('seuil_alerte')->default(10);
            $table->timestamps();
            
            $table->unique(['entrepot_id', 'produit_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('stocks');
    }
};