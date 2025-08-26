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
        Schema::table('camions', function (Blueprint $table) {
            $table->string('nom')->nullable()->after('franchise_id');
            $table->string('numero_immatriculation')->nullable()->after('immatriculation');
            $table->decimal('capacite_volume', 8, 2)->nullable()->after('annee');
            $table->decimal('capacite_poids', 8, 2)->nullable()->after('capacite_volume');
            $table->text('adresse')->nullable()->after('emplacement_actuel');
            $table->text('equipements')->nullable()->after('adresse');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('camions', function (Blueprint $table) {
            $table->dropColumn(['nom', 'numero_immatriculation', 'capacite_volume', 'capacite_poids', 'adresse', 'equipements']);
        });
    }
};
