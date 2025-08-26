<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('camions', function (Blueprint $table) {
            // Renommer numero_plaque en immatriculation
            $table->renameColumn('numero_plaque', 'immatriculation');
            
            // Ajouter les nouvelles colonnes
            $table->string('couleur')->after('annee')->nullable();
            $table->string('numero_chassis')->after('couleur')->unique()->nullable();
            $table->string('emplacement_actuel')->after('franchise_id')->nullable();
            $table->text('notes')->after('emplacement_actuel')->nullable();
            
            // Mettre à jour l'enum statut pour correspondre aux besoins
            $table->enum('statut', ['disponible', 'en_mission', 'maintenance', 'hors_service'])->default('disponible')->change();
        });
    }

    public function down(): void
    {
        Schema::table('camions', function (Blueprint $table) {
            $table->renameColumn('immatriculation', 'numero_plaque');
            $table->dropColumn(['couleur', 'numero_chassis', 'emplacement_actuel', 'notes']);
            $table->enum('statut', ['disponible', 'attribue', 'maintenance', 'panne'])->default('disponible')->change();
        });
    }
};