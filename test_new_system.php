<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "🧪 TEST DU NOUVEAU SYSTÈME AUTOMATIQUE\n\n";

// Chercher le client
$client = \App\Models\Client::where('email', 'onfanda2@gmail.com')->first();
echo "Client: {$client->email}\n";
echo "Points avant test: {$client->points_fidelite}\n\n";

// Chercher une commande récente
$commande = $client->commandesClients()->orderBy('created_at', 'desc')->first();
echo "Test avec commande: {$commande->numero_commande}\n";
echo "Statut: {$commande->statut} | Paiement: {$commande->statut_paiement}\n";
echo "Points actuels commande: {$commande->points_fidelite_gagnes}\n\n";

echo "🔄 Simulation d'une mise à jour de commande...\n";

// Forcer une mise à jour (touch) pour déclencher le hook
$commande->notes_interne = 'Test système automatique - ' . now();
$commande->save();

echo "✅ Commande mise à jour, hooks déclenchés\n\n";

// Vérifier le résultat
$client->refresh();
$carte = $client->carteFidelite;
$carte->refresh();

echo "📊 RÉSULTAT APRÈS TEST:\n";
echo "Points client: {$client->points_fidelite}\n";
echo "Points carte cumulés: {$carte->points_accumulated}\n";
echo "Points carte disponibles: {$carte->points_available}\n";

// Calculer le total théorique
$totalTheorique = $client->commandesClients()
    ->where('points_fidelite_gagnes', '>', 0)
    ->sum('points_fidelite_gagnes');

echo "\n🔍 VÉRIFICATION:\n";
echo "Total théorique: {$totalTheorique}\n";
echo "Total client: {$client->points_fidelite}\n";
echo "Synchronisation: " . ($totalTheorique == $client->points_fidelite ? "✅ OK" : "❌ ERREUR") . "\n";