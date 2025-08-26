<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Mail;
use App\Models\Client;

echo "🚀 TEST ENVOI DIRECT ULTRA-SIMPLE\n\n";

$emailTest = 'onfanda2@gmail.com';

// Récupérer le client réel
$client = Client::where('email', $emailTest)->first();
if (!$client) {
    echo "❌ Client non trouvé\n";
    exit;
}

echo "✅ Client : {$client->prenom} {$client->nom} - {$client->points_fidelite} points\n\n";

// Niveau fidélité
$niveau = $client->points_fidelite >= 300 ? 'Or' : ($client->points_fidelite >= 100 ? 'Argent' : 'Bronze');

// Contenu HTML ultra-simple avec vraies données
$contenuHTML = "<!DOCTYPE html>
<html>
<head><meta charset=\"UTF-8\"><title>Newsletter</title></head>
<body style=\"font-family: Arial; padding: 20px; color: #333;\">
    <h1>DRIV'N COOK</h1>
    <h2>Newsletter fidélité mensuelle</h2>
    
    <p>Bonjour {$client->prenom},</p>
    
    <p>Voici votre récapitulatif mensuel du programme de fidélité.</p>
    
    <h3>Vos Points Fidélité</h3>
    <p><strong>{$client->points_fidelite} points disponibles</strong></p>
    <p>Niveau : {$niveau}</p>
    <p>Utilisez vos points : 10 points = 1€ de réduction</p>
    
    <h3>Ce mois-ci chez DRIV'N COOK</h3>
    <p>- Nouveaux plats du chef disponibles</p>
    <p>- Programme fidélité enrichi</p>
    <p>- Livraisons optimisées</p>
    <p>- Offres spéciales pour nos clients fidèles</p>
    
    <h3>Liens utiles</h3>
    <p>Commander : http://127.0.0.1:8000/client/commande/etape1</p>
    <p>Mes points : http://127.0.0.1:8000/client/dashboard</p>
    
    <hr>
    <p style=\"font-size: 12px; color: #666;\">
        DRIV'N COOK - Merci pour votre fidélité !<br>
        <a href=\"#\">Se désabonner</a>
    </p>
</body>
</html>";

try {
    echo "📤 Envoi DIRECT avec Mail::html()...\n";
    
    // Envoi direct sans classe Mailable complexe
    Mail::html($contenuHTML, function ($message) use ($emailTest, $client) {
        $message->to($emailTest)
                ->subject('TEST ENVOI DIRECT - Vos avantages fidélité DRIV\'N COOK')
                ->from('ocknfanda@gmail.com', 'DRIV\'N COOK');
    });
    
    echo "✅ Email envoyé avec succès en mode DIRECT !\n\n";
    
    echo "🎯 AVANTAGES DE CETTE MÉTHODE :\n";
    echo "   - Envoi immédiat (pas de queue)\n";
    echo "   - Pas de classe Mailable complexe\n";
    echo "   - HTML ultra-simple\n";
    echo "   - Vraies données du client intégrées\n";
    echo "   - Configuration Gmail directe\n\n";
    
    echo "📧 Vérifiez votre boîte mail maintenant !\n";
    echo "📧 Sujet : 'TEST ENVOI DIRECT - Vos avantages fidélité DRIV'N COOK'\n\n";
    
    echo "💡 Si cet email arrive, on utilisera cette méthode dans l'admin\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR : " . $e->getMessage() . "\n";
    echo "📋 Trace : " . $e->getTraceAsString() . "\n";
}