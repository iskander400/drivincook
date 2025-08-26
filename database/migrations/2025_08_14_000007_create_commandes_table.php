<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->string('numero_commande')->unique();
            $table->foreignId('franchise_id')->constrained()->onDelete('cascade');
            $table->foreignId('entrepot_id')->constrained()->onDelete('cascade');
            $table->enum('statut', ['en_attente', 'validee', 'preparee', 'livree', 'annulee'])->default('en_attente');
            $table->decimal('montant_total', 10, 2);
            $table->decimal('montant_drivncook', 10, 2); // 80% du total
            $table->decimal('montant_libre', 10, 2); // 20% du total
            $table->date('date_commande');
            $table->date('date_livraison_prevue')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('commandes');
    }
};