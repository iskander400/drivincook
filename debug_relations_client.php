<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Client;

echo "🔍 DEBUG RELATIONS ET PROPRIÉTÉS CLIENT\n\n";

$emailTest = 'onfanda2@gmail.com';
$client = Client::where('email', $emailTest)->first();

if (!$client) {
    echo "❌ Client non trouvé\n";
    exit;
}

echo "✅ Client : {$client->prenom} {$client->nom}\n\n";

echo "🔍 PROPRIÉTÉS DISPONIBLES :\n";
$attributes = $client->getAttributes();
foreach ($attributes as $key => $value) {
    echo "   - $key : " . (is_null($value) ? 'NULL' : $value) . "\n";
}

echo "\n🔍 TEST PROPRIÉTÉS UTILISÉES DANS personnaliserContenu() :\n";

// Test nom_complet
try {
    $nomComplet = $client->nom_complet;
    echo "✅ nom_complet : $nomComplet\n";
} catch (Exception $e) {
    echo "❌ nom_complet : ERREUR - " . $e->getMessage() . "\n";
    echo "   → Utiliser plutôt : '{$client->prenom} {$client->nom}'\n";
}

// Test carteFidelite
try {
    $carte = $client->carteFidelite;
    if ($carte) {
        echo "✅ carteFidelite existe\n";
        echo "   - points_available : {$carte->points_available}\n";
        echo "   - points_accumulated : {$carte->points_accumulated}\n";
        echo "   - niveau : {$carte->niveau}\n";
    } else {
        echo "❌ carteFidelite : NULL\n";
        echo "   → Utiliser plutôt : points_fidelite = {$client->points_fidelite}\n";
    }
} catch (Exception $e) {
    echo "❌ carteFidelite : ERREUR - " . $e->getMessage() . "\n";
}

// Test commandesClients
try {
    $commandes = $client->commandesClients();
    $count = $commandes->count();
    echo "✅ commandesClients() : $count commandes\n";
} catch (Exception $e) {
    echo "❌ commandesClients() : ERREUR - " . $e->getMessage() . "\n";
    echo "   → Utiliser une valeur par défaut\n";
}

echo "\n💡 SOLUTION : Corriger personnaliserContenu() pour utiliser les bonnes propriétés\n";