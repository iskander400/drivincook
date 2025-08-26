<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "🔧 CORRECTION COMPLÈTE DES POINTS FIDÉLITÉ\n\n";

// Chercher le client
$client = \App\Models\Client::where('email', 'onfanda2@gmail.com')->first();

if ($client) {
    echo "Client: {$client->email} (ID: {$client->id})\n";
    echo "Points actuels: {$client->points_fidelite}\n\n";
    
    // Recalculer TOUS les points depuis les commandes
    $commandes = $client->commandesClients()
        ->where('points_fidelite_gagnes', '>', 0)
        ->get();
    
    $totalPointsReel = $commandes->sum('points_fidelite_gagnes');
    echo "Commandes avec points: {$commandes->count()}\n";
    echo "Total points réel selon commandes: {$totalPointsReel}\n";
    echo "Différence à corriger: " . ($totalPointsReel - $client->points_fidelite) . "\n\n";
    
    if ($totalPointsReel != $client->points_fidelite) {
        echo "🔄 Mise à jour du client...\n";
        $client->points_fidelite = $totalPointsReel;
        $client->save();
        echo "✅ Points client corrigés: {$client->points_fidelite}\n";
        
        // Mise à jour de la carte fidélité
        $carte = $client->carteFidelite;
        if ($carte) {
            echo "🔄 Mise à jour de la carte fidélité...\n";
            $carte->points_accumulated = $totalPointsReel;
            $carte->points_available = $totalPointsReel - $carte->points_used;
            $carte->save();
            echo "✅ Carte mise à jour - Cumulés: {$carte->points_accumulated}, Disponibles: {$carte->points_available}\n";
        }
    } else {
        echo "✅ Aucune correction nécessaire, les totaux sont corrects.\n";
    }
    
    echo "\n📊 ÉTAT FINAL:\n";
    $client->refresh();
    $carte = $client->carteFidelite;
    $carte->refresh();
    
    echo "Points client: {$client->points_fidelite}\n";
    echo "Points carte cumulés: {$carte->points_accumulated}\n";
    echo "Points carte disponibles: {$carte->points_available}\n";
    echo "Points carte utilisés: {$carte->points_used}\n";
    
} else {
    echo "❌ Client non trouvé\n";
}