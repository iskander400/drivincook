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
        Schema::table('commande_details', function (Blueprint $table) {
            // Renommer la colonne 'source' en 'type_achat'
            $table->renameColumn('source', 'type_achat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('commande_details', function (Blueprint $table) {
            // Renommer la colonne 'type_achat' en 'source'
            $table->renameColumn('type_achat', 'source');
        });
    }
};
