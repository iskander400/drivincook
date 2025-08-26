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
        Schema::create('inscription_evenements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('evenement_id');
            $table->unsignedBigInteger('client_id');
            $table->enum('statut_inscription', ['confirmee', 'en_attente', 'annulee'])->default('confirmee');
            $table->integer('nombre_personnes')->default(1);
            $table->text('commentaires')->nullable();
            $table->text('besoins_particuliers')->nullable();
            $table->boolean('notification_rappel_envoye')->default(false);
            $table->datetime('date_inscription');
            $table->datetime('date_annulation')->nullable();
            $table->text('raison_annulation')->nullable();
            $table->timestamps();

            $table->foreign('evenement_id')->references('id')->on('evenements')->onDelete('cascade');
            $table->foreign('client_id')->references('id')->on('clients')->onDelete('cascade');
            
            $table->unique(['evenement_id', 'client_id']);
            $table->index(['evenement_id', 'statut_inscription']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscription_evenements');
    }
};
