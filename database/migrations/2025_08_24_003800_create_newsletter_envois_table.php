<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('newsletter_envois', function (Blueprint $table) {
            $table->id();
            $table->foreignId('newsletter_id')->constrained('newsletters')->onDelete('cascade');
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
            $table->string('email_destinataire');
            $table->enum('statut_envoi', ['en_attente', 'envoye', 'erreur', 'bounce'])->default('en_attente');
            $table->datetime('date_envoi')->nullable();
            $table->datetime('date_ouverture')->nullable();
            $table->datetime('date_clic')->nullable();
            $table->text('erreur_message')->nullable();
            $table->integer('tentatives')->default(0);
            $table->string('token_desabonnement', 64)->nullable()->unique();
            $table->timestamps();

            $table->index(['newsletter_id', 'statut_envoi']);
            $table->index(['client_id', 'date_envoi']);
            $table->index('token_desabonnement');
        });
    }

    public function down()
    {
        Schema::dropIfExists('newsletter_envois');
    }
};