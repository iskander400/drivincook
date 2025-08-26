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
        Schema::table('franchises', function (Blueprint $table) {
            $table->string('nom_contact')->nullable()->after('nom_entreprise');
            $table->string('prenom_contact')->nullable()->after('nom_contact');
            $table->string('email')->nullable()->after('prenom_contact');
            $table->string('telephone', 20)->nullable()->after('email');
            $table->text('adresse')->nullable()->after('telephone');
            $table->string('code_postal', 10)->nullable()->after('adresse');
            $table->string('ville')->nullable()->after('code_postal');
            $table->string('siret', 20)->nullable()->after('ville');
            $table->string('tva_intracommunautaire', 20)->nullable()->after('siret');
            $table->string('logo')->nullable()->after('tva_intracommunautaire');
            $table->text('description')->nullable()->after('logo');
            $table->string('site_web')->nullable()->after('description');
            $table->string('facebook')->nullable()->after('site_web');
            $table->string('instagram')->nullable()->after('facebook');
            $table->text('horaires_ouverture')->nullable()->after('instagram');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('franchises', function (Blueprint $table) {
            $table->dropColumn([
                'nom_contact', 'prenom_contact', 'email', 'telephone', 
                'adresse', 'code_postal', 'ville', 'siret', 
                'tva_intracommunautaire', 'logo', 'description', 
                'site_web', 'facebook', 'instagram', 'horaires_ouverture'
            ]);
        });
    }
};
