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
            // Ajouter les nouvelles colonnes
            $table->string('numero_vente')->unique()->after('id');
            $table->renameColumn('chiffre_affaires', 'montant_total');
            $table->string('client_nom')->nullable()->after('montant_total');
            $table->string('client_telephone', 20)->nullable()->after('client_nom');
            $table->enum('mode_paiement', ['especes', 'carte', 'cheque', 'virement'])->default('especes')->after('client_telephone');
            $table->dropColumn('commission_drivncook');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            $table->dropColumn(['numero_vente', 'client_nom', 'client_telephone', 'mode_paiement']);
            $table->renameColumn('montant_total', 'chiffre_affaires');
            $table->decimal('commission_drivncook', 10, 2)->after('chiffre_affaires');
        });
    }
};
