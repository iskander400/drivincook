<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "🚀 TEST COMPLET DU FLUX AUTOMATIQUE\n\n";

// Chercher le client
$client = \App\Models\Client::where('email', 'onfanda2@gmail.com')->first();
echo "Client: {$client->email}\n";
echo "Points avant nouveau test: {$client->points_fidelite}\n\n";

// Créer une nouvelle commande de test
echo "📝 Création d'une commande de test...\n";

$nouvelleCommande = \App\Models\CommandeClient::create([
    'numero_commande' => 'TEST-AUTOMATIC-' . time(),
    'client_id' => $client->id,
    'camion_id' => 1, // Assuming there's a camion with ID 1
    'statut' => 'en_attente',
    'statut_paiement' => 'en_attente',
    'montant_total' => 15.00,
    'montant_final' => 15.00,
    'mode_paiement' => 'especes',
    'date_retrait' => now()->addHours(2),
    'heure_retrait' => now()->addHours(2)->format('H:i'),
    'type_retrait' => 'sur_place'
]);

echo "Commande créée: {$nouvelleCommande->numero_commande} (ID: {$nouvelleCommande->id})\n";
echo "Points actuels commande: {$nouvelleCommande->points_fidelite_gagnes}\n";
echo "Points client: {$client->points_fidelite}\n\n";

// Étape 1: Marquer comme confirmée
echo "🔄 Étape 1: Confirmation de la commande...\n";
$nouvelleCommande->update([
    'statut' => 'confirmee',
    'date_confirmation' => now()
]);
$client->refresh();
echo "Points après confirmation: {$client->points_fidelite}\n\n";

// Étape 2: Marquer comme payée
echo "💰 Étape 2: Paiement de la commande...\n";
$nouvelleCommande->update([
    'statut_paiement' => 'paye'
]);
$client->refresh();
$nouvelleCommande->refresh();
echo "Points après paiement: {$client->points_fidelite}\n";
echo "Points commande: {$nouvelleCommande->points_fidelite_gagnes}\n\n";

// Vérifier le résultat final
$carte = $client->carteFidelite;
$carte->refresh();

echo "🎯 RÉSULTAT FINAL:\n";
echo "Points client: {$client->points_fidelite}\n";
echo "Points carte cumulés: {$carte->points_accumulated}\n";
echo "Points carte disponibles: {$carte->points_available}\n";

// Calculer le total théorique
$totalTheorique = $client->commandesClients()
    ->where('points_fidelite_gagnes', '>', 0)
    ->sum('points_fidelite_gagnes');

echo "\n✅ VÉRIFICATION FINALE:\n";
echo "Total théorique: {$totalTheorique}\n";
echo "Total client: {$client->points_fidelite}\n";
echo "Nouvelle commande points: {$nouvelleCommande->points_fidelite_gagnes}\n";
echo "Synchronisation: " . ($totalTheorique == $client->points_fidelite ? "✅ OK" : "❌ ERREUR") . "\n";

if ($nouvelleCommande->points_fidelite_gagnes == 5) {
    echo "🎉 SYSTÈME AUTOMATIQUE FONCTIONNEL !\n";
} else {
    echo "⚠️ Problème détecté avec l'attribution automatique\n";
}