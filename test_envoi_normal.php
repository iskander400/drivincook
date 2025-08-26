<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Newsletter;
use App\Models\Client;
use App\Services\NewsletterService;

echo "🧪 TEST ENVOI NORMAL (MÉTHODE COMPLÈTE)\n\n";

$emailTest = 'onfanda2@gmail.com';

// Créer une newsletter simple
$newsletter = Newsletter::create([
    'titre' => 'Test Envoi Normal - ' . date('H:i:s'),
    'sujet' => 'Test envoi normal DRIV\'N COOK',
    'contenu_html' => '<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Test</title></head>
<body style="font-family: Arial; padding: 20px; color: #333;">
    <h1>DRIV\'N COOK</h1>
    <p>Bonjour {{PRENOM_CLIENT}},</p>
    <p>Ceci est un test de la méthode d\'envoi normale.</p>
    <p>Vos points : <strong>{{POINTS_DISPONIBLES}} points</strong></p>
    <p>Niveau : {{NIVEAU_FIDELITE}}</p>
    <p>Total commandes : {{TOTAL_COMMANDES}}</p>
    <hr>
    <p style="font-size: 12px; color: #666;">
        <a href="{{TOKEN_DESABO}}">Se désabonner</a>
    </p>
</body>
</html>',
    'type_campagne' => 'fidelite',
    'statut' => 'brouillon'
]);

echo "📧 Newsletter créée ID: {$newsletter->id}\n";

$client = Client::where('email', $emailTest)->first();
echo "✅ Client : {$client->prenom} {$client->nom}\n\n";

try {
    echo "📤 Test envoi avec méthode normale complète...\n";
    
    $newsletterService = app(NewsletterService::class);
    
    // Simuler exactement ce que fait envoyerMaintenant()
    $resultats = $newsletterService->envoyerNewsletter($newsletter);
    
    echo "✅ Envoi terminé !\n";
    echo "📊 Résultats : envoyes={$resultats['envoyes']}, erreurs={$resultats['erreurs']}\n\n";
    
    if ($resultats['erreurs'] > 0) {
        echo "⚠️  Il y a eu des erreurs lors de l'envoi\n";
    } else {
        echo "🎯 Aucune erreur - vérifiez votre boîte mail dans 2-3 minutes\n";
        echo "📧 Sujet : 'Test envoi normal DRIV'N COOK'\n";
    }
    
} catch (Exception $e) {
    echo "❌ ERREUR : " . $e->getMessage() . "\n";
    echo "🔍 Trace : " . $e->getTraceAsString() . "\n";
} finally {
    // Nettoyer
    $newsletter->delete();
    echo "\n🧹 Newsletter supprimée\n";
}