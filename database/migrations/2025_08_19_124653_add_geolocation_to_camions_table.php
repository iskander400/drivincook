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
            $table->decimal('latitude', 10, 8)->nullable()->after('franchise_id');
            $table->decimal('longitude', 11, 8)->nullable()->after('latitude');
            $table->string('adresse_actuelle')->nullable()->after('longitude');
            $table->string('ville_actuelle')->default('Paris')->after('adresse_actuelle');
            $table->string('code_postal_actuel')->nullable()->after('ville_actuelle');
            $table->boolean('en_service')->default(false)->after('code_postal_actuel');
            $table->time('heure_ouverture')->default('11:00')->after('en_service');
            $table->time('heure_fermeture')->default('19:00')->after('heure_ouverture');
            $table->timestamp('derniere_position_maj')->nullable()->after('heure_fermeture');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('camions', function (Blueprint $table) {
            $table->dropColumn([
                'latitude',
                'longitude', 
                'adresse_actuelle',
                'ville_actuelle',
                'code_postal_actuel',
                'en_service',
                'heure_ouverture',
                'heure_fermeture',
                'derniere_position_maj'
            ]);
        });
    }
};
