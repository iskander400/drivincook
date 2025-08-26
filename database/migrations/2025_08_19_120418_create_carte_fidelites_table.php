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
        Schema::create('carte_fidelites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->string('numero_carte')->unique();
            $table->integer('points_accumulated')->default(0);
            $table->integer('points_used')->default(0);
            $table->integer('points_available')->default(0);
            $table->enum('niveau', ['bronze', 'argent', 'or', 'platine'])->default('bronze');
            $table->date('date_activation');
            $table->date('date_expiration')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamp('derniere_utilisation')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carte_fidelites');
    }
};
