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
        Schema::table('ventes', function (Blueprint $table) {
            if (!Schema::hasColumn('ventes', 'montant_ht')) {
                $table->decimal('montant_ht', 10, 2)->nullable()->after('date_vente');
            }
            if (!Schema::hasColumn('ventes', 'montant_tva')) {
                $table->decimal('montant_tva', 10, 2)->nullable()->after('montant_ht');
            }
            if (!Schema::hasColumn('ventes', 'taux_tva')) {
                $table->decimal('taux_tva', 5, 2)->default(20.00)->after('montant_tva');
            }
            if (!Schema::hasColumn('ventes', 'client_email')) {
                $table->string('client_email')->nullable()->after('client_telephone');
            }
            if (!Schema::hasColumn('ventes', 'statut')) {
                $table->enum('statut', ['payee', 'en_attente', 'annulee'])->default('payee')->after('mode_paiement');
            }
        });

        Schema::table('vente_details', function (Blueprint $table) {
            if (!Schema::hasColumn('vente_details', 'sous_total')) {
                $table->decimal('sous_total', 10, 2)->nullable()->after('prix_unitaire');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            $table->dropColumn(['montant_ht', 'montant_tva', 'taux_tva', 'client_email', 'statut']);
        });

        Schema::table('vente_details', function (Blueprint $table) {
            $table->dropColumn('sous_total');
        });
    }
};
