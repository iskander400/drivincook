<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Newsletter;
use App\Models\Client;
use App\Services\NewsletterService;

echo "🧪 TEST NEWSLETTER AVEC DONNÉES CLIENT RÉEL\n\n";

$emailTest = 'onfanda2@gmail.com';

// Vérifier que le client existe
$client = Client::where('email', $emailTest)->first();
if (!$client) {
    echo "❌ Client $emailTest non trouvé dans la base\n";
    echo "📋 Clients disponibles :\n";
    $clients = Client::select('email', 'prenom', 'nom', 'points_fidelite')->limit(5)->get();
    foreach ($clients as $c) {
        echo "   - {$c->email} ({$c->prenom} {$c->nom} - {$c->points_fidelite} points)\n";
    }
    exit;
}

echo "✅ Client trouvé : {$client->prenom} {$client->nom}\n";
echo "📊 Points fidélité : {$client->points_fidelite}\n";
echo "📧 Email : {$client->email}\n\n";

// Créer une newsletter de test avec template simplifié
$newsletter = Newsletter::create([
    'titre' => 'Test Données Client Réel - ' . date('Y-m-d H:i'),
    'sujet' => 'Test avec vos vraies données - DRIV\'N COOK',
    'contenu_html' => '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Newsletter DRIV\'N COOK</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; margin: 0; padding: 20px; background-color: #ffffff; color: #333333; }
        .container { max-width: 600px; margin: 0 auto; }
        .header { border-bottom: 2px solid #333333; padding-bottom: 20px; margin-bottom: 30px; text-align: center; }
        .points-box { border: 1px solid #cccccc; padding: 20px; margin: 20px 0; text-align: center; background-color: #f9f9f9; }
        .points-number { font-size: 24px; font-weight: bold; color: #333333; }
        .footer { border-top: 1px solid #cccccc; padding-top: 20px; margin-top: 40px; font-size: 14px; color: #666666; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>DRIV\'N COOK</h1>
            <p>Test avec vos vraies données</p>
        </div>
        <div class="content">
            <p>Bonjour {{PRENOM_CLIENT}},</p>
            
            <p>Ce test utilise maintenant VOS VRAIES DONNÉES !</p>
            
            <div class="points-box">
                <h2>Vos Vrais Points Fidélité</h2>
                <div class="points-number">{{POINTS_DISPONIBLES}} points</div>
                <p>Ces points viennent directement de votre compte !</p>
            </div>
            
            <p>Nom complet : {{PRENOM_CLIENT}} {{NOM_CLIENT}}</p>
            <p>Email : {{EMAIL_CLIENT}}</p>
            <p>Points cumulés : {{POINTS_CUMULES}}</p>
            <p>Niveau fidélité : {{NIVEAU_FIDELITE}}</p>
        </div>
        <div class="footer">
            <p><strong>DRIV\'N COOK</strong></p>
            <p>Test réussi avec vraies données !</p>
        </div>
    </div>
</body>
</html>',
    'type_campagne' => 'fidelite',
    'statut' => 'brouillon'
]);

echo "📧 Newsletter créée avec ID: {$newsletter->id}\n\n";

try {
    echo "📤 Envoi du test avec données client réel...\n";
    
    $newsletterService = app(NewsletterService::class);
    $newsletterService->envoyerTestNewsletter($newsletter, $emailTest);
    
    echo "✅ Newsletter de test envoyée avec succès !\n";
    echo "📊 Cette fois avec VOS VRAIES DONNÉES :\n";
    echo "   - Nom : {$client->prenom} {$client->nom}\n";
    echo "   - Points : {$client->points_fidelite}\n";
    echo "   - Email : {$client->email}\n\n";
    echo "🎯 Vérifiez votre boîte mail dans 1-2 minutes !\n";
    echo "📧 Vous devriez voir vos vraies informations cette fois\n\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR : " . $e->getMessage() . "\n";
} finally {
    // Nettoyer la newsletter de test
    $newsletter->delete();
    echo "🧹 Newsletter de test supprimée\n";
}