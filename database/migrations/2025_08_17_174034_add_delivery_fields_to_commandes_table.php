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
        Schema::table('commandes', function (Blueprint $table) {
            if (!Schema::hasColumn('commandes', 'mode_livraison')) {
                $table->enum('mode_livraison', ['livraison_camion', 'retrait_entrepot'])
                      ->default('livraison_camion')
                      ->after('date_livraison_prevue');
            }
            if (!Schema::hasColumn('commandes', 'adresse_livraison')) {
                $table->text('adresse_livraison')->nullable()->after('mode_livraison');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('commandes', function (Blueprint $table) {
            if (Schema::hasColumn('commandes', 'adresse_livraison')) {
                $table->dropColumn('adresse_livraison');
            }
            if (Schema::hasColumn('commandes', 'mode_livraison')) {
                $table->dropColumn('mode_livraison');
            }
        });
    }
};
