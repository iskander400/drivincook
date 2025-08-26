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
        Schema::create('plats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained()->onDelete('cascade');
            $table->string('nom_fr');
            $table->string('nom_en')->nullable();
            $table->string('nom_es')->nullable();
            $table->text('description_fr')->nullable();
            $table->text('description_en')->nullable();
            $table->text('description_es')->nullable();
            $table->text('ingredients_fr')->nullable();
            $table->text('ingredients_en')->nullable();
            $table->text('ingredients_es')->nullable();
            $table->decimal('prix', 8, 2);
            $table->string('image_url')->nullable();
            $table->integer('temps_preparation')->nullable(); // en minutes
            $table->enum('allergenes', ['gluten', 'lactose', 'arachides', 'fruits_coque', 'oeufs', 'poisson', 'crustaces', 'soja', 'sesame', 'sulfites', 'celeri', 'moutarde', 'lupin', 'mollusques'])->nullable();
            $table->boolean('vegetarien')->default(false);
            $table->boolean('vegan')->default(false);
            $table->boolean('sans_gluten')->default(false);
            $table->boolean('disponible')->default(true);
            $table->boolean('populaire')->default(false);
            $table->integer('calories')->nullable();
            $table->integer('ordre')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plats');
    }
};
