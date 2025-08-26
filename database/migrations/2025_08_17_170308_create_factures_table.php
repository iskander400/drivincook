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
        Schema::create('factures', function (Blueprint $table) {
            $table->id();
            $table->string('numero_facture')->unique();
            $table->foreignId('franchise_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['commande', 'redevance']); // commande = facture produits, redevance = 4% CA
            
            // Pour factures de commandes
            $table->foreignId('commande_id')->nullable()->constrained()->onDelete('set null');
            
            // Pour factures de redevance
            $table->integer('mois')->nullable(); // 1-12
            $table->integer('annee')->nullable(); // 2024, 2025...
            $table->decimal('ca_base', 10, 2)->nullable(); // CA sur lequel est calculée la redevance
            $table->decimal('pourcentage_redevance', 5, 2)->nullable(); // 4.00
            
            // Montants
            $table->decimal('montant_ht', 10, 2);
            $table->decimal('montant_tva', 10, 2)->default(0);
            $table->decimal('montant_ttc', 10, 2);
            
            // Statuts et dates
            $table->enum('statut', ['en_attente', 'payee', 'en_retard', 'annulee'])->default('en_attente');
            $table->date('date_facture');
            $table->date('date_echeance');
            $table->date('date_paiement')->nullable();
            
            // Mode de paiement
            $table->enum('mode_paiement', ['virement', 'carte', 'prelevement', 'cheque'])->nullable();
            $table->string('reference_paiement')->nullable(); // N° transaction, etc.
            
            // Adresse de livraison (pour factures commandes)
            $table->enum('mode_livraison', ['livraison_camion', 'retrait_entrepot'])->default('livraison_camion');
            $table->text('adresse_livraison')->nullable();
            
            $table->text('notes')->nullable();
            $table->timestamps();
            
            // Index pour optimiser les requêtes
            $table->index(['franchise_id', 'type']);
            $table->index(['franchise_id', 'mois', 'annee']);
            $table->index(['statut', 'date_echeance']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};
