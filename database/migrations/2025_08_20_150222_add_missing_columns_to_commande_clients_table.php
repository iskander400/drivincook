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
        Schema::table('commande_clients', function (Blueprint $table) {
            // Ajouter les colonnes manquantes
            $table->foreignId('camion_id')->nullable()->constrained('camions')->onDelete('cascade')->after('client_id');
            $table->enum('type_retrait', ['retrait_camion', 'livraison'])->default('retrait_camion')->after('statut');
            $table->date('date_retrait')->nullable()->after('type_retrait');
            $table->time('heure_retrait')->nullable()->after('date_retrait');
            $table->string('lieu_retrait')->nullable()->after('heure_retrait');
            $table->decimal('montant_total', 10, 2)->nullable()->after('lieu_retrait');
            $table->decimal('montant_reduction', 10, 2)->default(0)->after('montant_total');
            $table->decimal('montant_final', 10, 2)->nullable()->after('montant_reduction');
            $table->enum('mode_paiement', ['carte', 'especes', 'paypal', 'fidelite'])->nullable()->after('montant_final');
            $table->enum('statut_paiement', ['en_attente', 'paye', 'rembourse'])->default('en_attente')->after('mode_paiement');
            $table->integer('points_fidelite_utilises')->default(0)->after('statut_paiement');
            $table->integer('points_fidelite_gagnes')->default(0)->after('points_fidelite_utilises');
            $table->timestamp('date_confirmation')->nullable()->after('points_fidelite_gagnes');
            $table->timestamp('date_preparation')->nullable()->after('date_confirmation');
            $table->timestamp('date_pret')->nullable()->after('date_preparation');
            $table->timestamp('date_recuperation')->nullable()->after('date_pret');
            
            // Ajouter les index
            $table->index(['camion_id', 'date_retrait']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('commande_clients', function (Blueprint $table) {
            $table->dropForeign(['camion_id']);
            $table->dropColumn([
                'camion_id',
                'type_retrait',
                'date_retrait', 
                'heure_retrait',
                'lieu_retrait',
                'montant_total',
                'montant_reduction',
                'montant_final',
                'mode_paiement',
                'statut_paiement',
                'points_fidelite_utilises',
                'points_fidelite_gagnes',
                'date_confirmation',
                'date_preparation',
                'date_pret',
                'date_recuperation'
            ]);
            $table->dropIndex(['camion_id', 'date_retrait']);
        });
    }
};
