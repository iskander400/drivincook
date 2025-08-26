<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('newsletters', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('sujet');
            $table->longText('contenu_html');
            $table->longText('contenu_text')->nullable();
            $table->enum('type_campagne', ['newsletter_mensuelle', 'promotion', 'annonce', 'fidelite'])->default('newsletter_mensuelle');
            $table->enum('statut', ['brouillon', 'plannifiee', 'en_cours', 'envoyee', 'annulee'])->default('brouillon');
            $table->datetime('date_planifiee')->nullable();
            $table->datetime('date_envoyee')->nullable();
            $table->integer('destinataires_count')->default(0);
            $table->integer('envoyes_count')->default(0);
            $table->integer('erreurs_count')->default(0);
            $table->string('template_utilise')->default('default');
            $table->json('metadonnees')->nullable();
            $table->timestamps();

            $table->index(['statut', 'date_planifiee']);
            $table->index(['type_campagne', 'created_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('newsletters');
    }
};