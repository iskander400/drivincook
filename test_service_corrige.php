<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Newsletter;
use App\Models\Client;
use App\Services\NewsletterService;

echo "🔧 TEST SERVICE CORRIGÉ (SANS MAILABLE)\n\n";

$emailTest = 'onfanda2@gmail.com';

// Utiliser le template ultra-simple
$newsletter = Newsletter::create([
    'titre' => 'Test Service Corrigé - ' . date('H:i:s'),
    'sujet' => 'Newsletter corrigée DRIV\'N COOK',
    'contenu_html' => '<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Newsletter</title></head>
<body style="font-family: Arial; padding: 20px; color: #333;">
    <h1>DRIV\'N COOK</h1>
    <h2>Newsletter fidélité mensuelle</h2>
    
    <p>Bonjour {{PRENOM_CLIENT}},</p>
    
    <p>TEST DU SERVICE CORRIGÉ - Cette newsletter utilise maintenant Mail::html() direct</p>
    
    <h3>Vos Points Fidélité</h3>
    <p><strong>{{POINTS_DISPONIBLES}} points disponibles</strong></p>
    <p>Niveau : {{NIVEAU_FIDELITE}}</p>
    
    <h3>Informations client</h3>
    <p>Nom : {{PRENOM_CLIENT}} {{NOM_CLIENT}}</p>
    <p>Email : {{EMAIL_CLIENT}}</p>
    <p>Total commandes : {{TOTAL_COMMANDES}}</p>
    
    <hr>
    <p style="font-size: 12px; color: #666;">
        DRIV\'N COOK - Service corrigé !<br>
        <a href="{{TOKEN_DESABO}}">Se désabonner</a>
    </p>
</body>
</html>',
    'type_campagne' => 'newsletter_mensuelle',
    'statut' => 'brouillon'
]);

echo "📧 Newsletter créée ID: {$newsletter->id}\n\n";

try {
    echo "🔧 Test avec SERVICE CORRIGÉ...\n";
    
    // Test avec la méthode normale corrigée
    $newsletterService = app(NewsletterService::class);
    $resultats = $newsletterService->envoyerNewsletter($newsletter);
    
    echo "✅ Envoi terminé avec service corrigé !\n";
    echo "📊 Résultats : envoyes={$resultats['envoyes']}, erreurs={$resultats['erreurs']}\n\n";
    
    if ($resultats['erreurs'] == 0) {
        echo "🎉 SERVICE RÉPARÉ AVEC SUCCÈS !\n";
        echo "📧 Modifications apportées :\n";
        echo "   - Suppression de ShouldQueue dans NewsletterMail\n";
        echo "   - Utilisation de Mail::html() direct\n";
        echo "   - Évitement des conflits de méthodes\n";
        echo "   - Template ultra-simple anti-spam\n\n";
        echo "🎯 Vérifiez votre boîte mail dans 1-2 minutes !\n";
        echo "📧 Sujet : 'Newsletter corrigée DRIV'N COOK'\n";
    }
    
} catch (Exception $e) {
    echo "❌ ERREUR : " . $e->getMessage() . "\n";
} finally {
    $newsletter->delete();
    echo "\n🧹 Newsletter supprimée\n";
}