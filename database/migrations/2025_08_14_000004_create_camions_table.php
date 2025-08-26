<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('camions', function (Blueprint $table) {
            $table->id();
            $table->string('numero_plaque')->unique();
            $table->string('marque');
            $table->string('modele');
            $table->integer('annee');
            $table->integer('kilometrage')->default(0);
            $table->enum('statut', ['disponible', 'attribue', 'maintenance', 'panne'])->default('disponible');
            $table->foreignId('franchise_id')->nullable()->constrained()->onDelete('set null');
            $table->date('date_derniere_revision')->nullable();
            $table->date('date_prochaine_revision')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('camions');
    }
};