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
        Schema::create('signalement_pannes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('camion_id')->constrained('camions')->onDelete('cascade');
            $table->foreignId('franchise_id')->constrained('franchises')->onDelete('cascade');
            $table->string('type_panne');
            $table->text('description');
            $table->enum('urgence', ['faible', 'moyenne', 'haute', 'critique'])->default('moyenne');
            $table->enum('statut', ['signale', 'en_cours', 'resolu', 'ignore'])->default('signale');
            $table->text('commentaire_admin')->nullable();
            $table->timestamp('date_resolution')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('signalement_pannes');
    }
};
