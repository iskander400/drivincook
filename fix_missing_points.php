<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "🔧 CORRECTION DES POINTS MANQUANTS\n\n";

// Chercher le client
$client = \App\Models\Client::where('email', 'onfanda2@gmail.com')->first();

if ($client) {
    echo "Client trouvé - ID: {$client->id}\n";
    echo "Points actuels: {$client->points_fidelite}\n";
    
    // Calculer le total réel des points gagnés
    $commandes = $client->commandesClients()->where('points_fidelite_gagnes', '>', 0)->get();
    $totalPointsCommandes = $commandes->sum('points_fidelite_gagnes');
    
    echo "Total points selon commandes: {$totalPointsCommandes}\n";
    echo "Points manquants: " . ($totalPointsCommandes - $client->points_fidelite) . "\n\n";
    
    // Correction 1: Mettre à jour le client
    echo "🔄 Mise à jour des points du client...\n";
    $client->points_fidelite = $totalPointsCommandes;
    $client->save();
    echo "✅ Points client mis à jour: {$client->points_fidelite}\n";
    
    // Correction 2: Mettre à jour la carte fidélité
    $carte = $client->carteFidelite;
    if ($carte) {
        echo "🔄 Mise à jour de la carte fidélité...\n";
        $carte->points_accumulated = $totalPointsCommandes;
        $carte->points_available = $totalPointsCommandes - $carte->points_used;
        $carte->save();
        echo "✅ Carte fidélité mise à jour:\n";
        echo "   - Points cumulés: {$carte->points_accumulated}\n";
        echo "   - Points disponibles: {$carte->points_available}\n";
        echo "   - Points utilisés: {$carte->points_used}\n";
    } else {
        echo "⚠️ Pas de carte fidélité trouvée\n";
    }
    
    echo "\n🎉 CORRECTION TERMINÉE !\n";
    echo "Le client a maintenant {$totalPointsCommandes} points au lieu de 15.\n";
    
} else {
    echo "❌ Client non trouvé\n";
}