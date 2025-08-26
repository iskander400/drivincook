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
        Schema::create('commande_clients', function (Blueprint $table) {
            $table->id();
            $table->string('numero_commande')->unique();
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->enum('statut', ['panier', 'en_attente_paiement', 'payee', 'en_preparation', 'prete', 'en_livraison', 'livree', 'annulee'])->default('panier');
            $table->decimal('montant_ht', 10, 2)->default(0);
            $table->decimal('montant_tva', 10, 2)->default(0);
            $table->decimal('montant_ttc', 10, 2)->default(0);
            $table->decimal('frais_livraison', 8, 2)->default(0);
            $table->decimal('remise', 8, 2)->default(0);
            $table->integer('points_utilises')->default(0);
            $table->integer('points_gagnes')->default(0);
            $table->enum('mode_livraison', ['retrait', 'livraison', 'sur_place'])->default('retrait');
            $table->text('adresse_livraison')->nullable();
            $table->string('ville_livraison')->nullable();
            $table->string('code_postal_livraison')->nullable();
            $table->timestamp('date_commande')->nullable();
            $table->timestamp('date_souhaite_livraison')->nullable();
            $table->timestamp('date_livraison_reelle')->nullable();
            $table->enum('methode_paiement', ['carte', 'paypal', 'especes', 'cheque'])->nullable();
            $table->string('transaction_id')->nullable();
            $table->text('notes_client')->nullable();
            $table->text('notes_interne')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commande_clients');
    }
};
