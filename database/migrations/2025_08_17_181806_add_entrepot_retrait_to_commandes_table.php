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
            if (!Schema::hasColumn('commandes', 'entrepot_retrait_id')) {
                $table->unsignedBigInteger('entrepot_retrait_id')->nullable()->after('mode_livraison');
                $table->foreign('entrepot_retrait_id')->references('id')->on('entrepots')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('commandes', function (Blueprint $table) {
            if (Schema::hasColumn('commandes', 'entrepot_retrait_id')) {
                $table->dropForeign(['entrepot_retrait_id']);
                $table->dropColumn('entrepot_retrait_id');
            }
        });
    }
};
