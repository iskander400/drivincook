<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('maintenance_camions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('camion_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['revision', 'reparation', 'panne']);
            $table->date('date_intervention');
            $table->text('description');
            $table->decimal('cout', 8, 2)->nullable();
            $table->string('garage')->nullable();
            $table->integer('kilometrage_intervention');
            $table->enum('statut', ['planifiee', 'en_cours', 'terminee'])->default('planifiee');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('maintenance_camions');
    }
};