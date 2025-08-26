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
        Schema::create('evenements', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description');
            $table->enum('type_evenement', ['degustation', 'achat_avantageux', 'animation'])->default('degustation');
            $table->enum('statut', ['planifie', 'en_cours', 'termine', 'annule'])->default('planifie');
            $table->datetime('date_debut');
            $table->datetime('date_fin')->nullable();
            $table->string('lieu')->nullable();
            $table->text('adresse_complete')->nullable();
            $table->unsignedBigInteger('camion_id')->nullable();
            $table->unsignedBigInteger('entrepot_id')->nullable();
            $table->decimal('prix', 8, 2)->nullable()->comment('Prix pour participation si payant');
            $table->integer('places_disponibles')->nullable()->comment('Nombre de places limitées');
            $table->integer('inscriptions_count')->default(0)->comment('Nombre d\'inscriptions actuelles');
            $table->boolean('inscription_requise')->default(false);
            $table->boolean('inscription_ouverte')->default(true);
            $table->datetime('limite_inscription')->nullable();
            $table->json('produits_concernes')->nullable()->comment('IDs des produits en promotion si achat_avantageux');
            $table->decimal('reduction_pourcentage', 5, 2)->nullable()->comment('% de réduction si applicable');
            $table->decimal('reduction_montant', 8, 2)->nullable()->comment('Montant fixe de réduction si applicable');
            $table->text('conditions')->nullable()->comment('Conditions spéciales');
            $table->text('informations_pratiques')->nullable();
            $table->string('image_evenement')->nullable();
            $table->boolean('notification_envoyee')->default(false);
            $table->boolean('rappel_envoye')->default(false);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->foreign('camion_id')->references('id')->on('camions')->onDelete('set null');
            $table->foreign('entrepot_id')->references('id')->on('entrepots')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            
            $table->index(['type_evenement', 'statut']);
            $table->index(['date_debut', 'date_fin']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evenements');
    }
};
