<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Client;

echo "🔍 DEBUG CLIENT NEWSLETTER SUBSCRIPTION\n\n";

$emailTest = 'onfanda2@gmail.com';

$client = Client::where('email', $emailTest)->first();

if (!$client) {
    echo "❌ Client non trouvé\n";
    exit;
}

echo "✅ Client trouvé : {$client->prenom} {$client->nom}\n";
echo "📧 Email : {$client->email}\n";
echo "📊 Points : {$client->points_fidelite}\n\n";

echo "🔍 PROPRIÉTÉS NEWSLETTER :\n";
echo "- newsletter_subscribe : " . ($client->newsletter_subscribe ? 'OUI' : 'NON') . "\n";
echo "- compte_actif : " . ($client->compte_actif ? 'ACTIF' : 'INACTIF') . "\n\n";

// Vérifier si le client serait sélectionné pour l'envoi
$clientsAbonnes = Client::where('newsletter_subscribe', true)
                       ->where('compte_actif', true)
                       ->get();

echo "📋 TOTAL CLIENTS ABONNÉS AUX NEWSLETTERS : {$clientsAbonnes->count()}\n\n";

$clientTrouve = $clientsAbonnes->where('email', $emailTest)->first();
if ($clientTrouve) {
    echo "✅ Votre client SERA inclus dans les envois de newsletter\n";
} else {
    echo "❌ Votre client NE SERA PAS inclus dans les envois de newsletter\n";
    echo "\n🔧 SOLUTION : Activer l'abonnement newsletter\n";
    
    // Corriger l'abonnement
    $client->update([
        'newsletter_subscribe' => true,
        'compte_actif' => true
    ]);
    
    echo "✅ Abonnement newsletter activé pour {$client->email}\n";
    echo "✅ Compte activé pour {$client->email}\n";
    echo "\n🎯 Maintenant les newsletters normales devraient fonctionner !\n";
}

echo "\n📋 LISTE DES CLIENTS ABONNÉS :\n";
foreach ($clientsAbonnes as $c) {
    echo "   - {$c->email} ({$c->prenom} {$c->nom})\n";
}