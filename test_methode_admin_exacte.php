<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Services\NewsletterService;
use App\Models\Newsletter;
use App\Models\Client;

echo "🧪 TEST MÉTHODE ADMIN EXACTE\n\n";

$emailTest = 'onfanda2@gmail.com';

// Créer une newsletter exactement comme l'admin le fait
$newsletter = Newsletter::create([
    'titre' => 'Test Méthode Admin - ' . date('H:i:s'),
    'sujet' => 'Test depuis méthode admin DRIV\'N COOK',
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
        .content { margin-bottom: 30px; }
        .points-box { border: 1px solid #cccccc; padding: 20px; margin: 20px 0; text-align: center; background-color: #f9f9f9; }
        .points-number { font-size: 24px; font-weight: bold; color: #333333; }
        .footer { border-top: 1px solid #cccccc; padding-top: 20px; margin-top: 40px; font-size: 14px; color: #666666; text-align: center; }
        .unsubscribe { font-size: 12px; color: #999999; margin-top: 20px; }
        .unsubscribe a { color: #999999; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>DRIV\'N COOK</h1>
            <p>Test méthode admin exacte</p>
        </div>
        <div class="content">
            <p>Bonjour {{PRENOM_CLIENT}},</p>
            
            <p>Ce test reproduit exactement la méthode utilisée par l\'interface admin.</p>
            
            <div class="points-box">
                <h2>Vos Points Fidélité</h2>
                <div class="points-number">{{POINTS_DISPONIBLES}} points</div>
                <p>Niveau : {{NIVEAU_FIDELITE}}</p>
            </div>
            
            <p>Email : {{EMAIL_CLIENT}}</p>
            <p>Points totaux : {{POINTS_CUMULES}}</p>
        </div>
        <div class="footer">
            <p><strong>DRIV\'N COOK</strong></p>
            <p>Test système newsletter</p>
            <div class="unsubscribe">
                <p><a href="{{TOKEN_DESABO}}">Se désabonner</a></p>
            </div>
        </div>
    </div>
</body>
</html>',
    'type_campagne' => 'fidelite',
    'statut' => 'brouillon'
]);

echo "📧 Newsletter créée avec ID {$newsletter->id}\n\n";

try {
    echo "📤 Test avec méthode EXACTE de l'admin...\n";
    
    // Utiliser exactement la même méthode que le contrôleur admin
    $newsletterService = app(NewsletterService::class);
    $newsletterService->envoyerTestNewsletter($newsletter, $emailTest);
    
    echo "✅ Test envoyé avec méthode admin !\n\n";
    
    // Vérifier les logs
    echo "📋 Informations de debug :\n";
    $client = Client::where('email', $emailTest)->first();
    if ($client) {
        echo "   - Client trouvé : {$client->prenom} {$client->nom}\n";
        echo "   - Points : {$client->points_fidelite}\n";
        echo "   - Email : {$client->email}\n";
    } else {
        echo "   - Aucun client trouvé avec cet email\n";
    }
    
    echo "\n🎯 Vérifiez votre boîte mail dans 2-3 minutes !\n";
    echo "📧 Ce test utilise EXACTEMENT la même méthode que l'interface admin\n\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR : " . $e->getMessage() . "\n";
    echo "📋 Stack trace : " . $e->getTraceAsString() . "\n";
} finally {
    // Nettoyer
    $newsletter->delete();
    echo "🧹 Newsletter de test supprimée\n";
}