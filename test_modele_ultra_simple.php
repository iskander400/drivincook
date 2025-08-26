<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Newsletter;
use App\Models\Client;
use App\Services\NewsletterService;

echo "🧪 TEST MODÈLE PRÉDÉFINI ULTRA-SIMPLE\n\n";

$emailTest = 'onfanda2@gmail.com';

// Utiliser le nouveau template ultra-simple (comme dans l'admin)
$newsletter = Newsletter::create([
    'titre' => 'Test Modèle Ultra-Simple - ' . date('H:i:s'),
    'sujet' => 'Vos avantages fidélité DRIV\'N COOK - ' . date('M Y'),
    'contenu_html' => '<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Newsletter</title></head>
<body style="font-family: Arial; padding: 20px; color: #333;">
    <h1>DRIV\'N COOK</h1>
    <h2>Newsletter fidélité mensuelle</h2>
    
    <p>Bonjour {{PRENOM_CLIENT}},</p>
    
    <p>Voici votre récapitulatif mensuel du programme de fidélité.</p>
    
    <h3>Vos Points Fidélité</h3>
    <p><strong>{{POINTS_DISPONIBLES}} points disponibles</strong></p>
    <p>Niveau : {{NIVEAU_FIDELITE}}</p>
    <p>Utilisez vos points : 10 points = 1€ de réduction</p>
    
    <h3>Ce mois-ci chez DRIV\'N COOK</h3>
    <p>- Nouveaux plats du chef disponibles</p>
    <p>- Programme fidélité enrichi</p>
    <p>- Livraisons optimisées</p>
    <p>- Offres spéciales pour nos clients fidèles</p>
    
    <h3>Liens utiles</h3>
    <p>Commander : http://127.0.0.1:8000/client/commande/etape1</p>
    <p>Mes points : http://127.0.0.1:8000/client/dashboard</p>
    
    <hr>
    <p style="font-size: 12px; color: #666;">
        DRIV\'N COOK - Merci pour votre fidélité !<br>
        <a href="{{TOKEN_DESABO}}">Se désabonner</a>
    </p>
</body>
</html>',
    'type_campagne' => 'newsletter_mensuelle',
    'statut' => 'brouillon'
]);

echo "📧 Newsletter créée ID: {$newsletter->id}\n\n";

try {
    echo "📤 Test avec modèle prédéfini ULTRA-SIMPLE...\n";
    
    $newsletterService = app(NewsletterService::class);
    $resultats = $newsletterService->envoyerNewsletter($newsletter);
    
    echo "✅ Envoi terminé !\n";
    echo "📊 Résultats : envoyes={$resultats['envoyes']}, erreurs={$resultats['erreurs']}\n\n";
    
    if ($resultats['erreurs'] == 0) {
        echo "🎯 Template ultra-simple envoyé sans erreur !\n";
        echo "📧 Caractéristiques anti-spam :\n";
        echo "   - Aucun CSS complexe (juste style inline basique)\n";
        echo "   - Aucune div/classe CSS\n";
        echo "   - Structure HTML minimale\n";
        echo "   - Liens en texte brut\n";
        echo "   - Couleurs sobres uniquement\n\n";
        echo "🎯 Vérifiez votre boîte mail dans 2-3 minutes\n";
        echo "📧 Sujet : 'Vos avantages fidélité DRIV'N COOK'\n";
    }
    
} catch (Exception $e) {
    echo "❌ ERREUR : " . $e->getMessage() . "\n";
} finally {
    $newsletter->delete();
    echo "\n🧹 Newsletter supprimée\n";
}