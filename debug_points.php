<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Chercher le client
$client = \App\Models\Client::where('email', 'onfanda2@gmail.com')->first();

if ($client) {
    echo "Client trouvé - ID: {$client->id}\n";
    echo "Points fidelite (champ client): {$client->points_fidelite}\n\n";
    
    // Vérifier la carte de fidélité d'abord
    $carte = \App\Models\CarteFidelite::where('client_id', $client->id)->first();
    if ($carte) {
        echo "Carte fidélité:\n";
        echo "Points cumules: {$carte->points_accumulated}\n";
        echo "Points utilisés: {$carte->points_used}\n";
        if (isset($carte->points_available)) {
            echo "Points disponibles: {$carte->points_available}\n";
        }
        echo "\n";
    } else {
        echo "Aucune carte fidélité trouvée\n\n";
    }
    
    echo "Ses commandes avec points:\n";
    $commandes = $client->commandesClients()->where('points_fidelite_gagnes', '>', 0)->orderBy('created_at', 'desc')->get();
    
    $totalPointsGagnesCommandes = 0;
    
    foreach ($commandes as $cmd) {
        echo "- ID: {$cmd->id} | Numéro: {$cmd->numero_commande} | Statut: {$cmd->statut} | Paiement: {$cmd->statut_paiement} | Points gagnés: {$cmd->points_fidelite_gagnes} | Créée: {$cmd->created_at}\n";
        $totalPointsGagnesCommandes += $cmd->points_fidelite_gagnes;
    }
    
    echo "\n📊 ANALYSE DES POINTS:\n";
    echo "Commandes avec points: " . $commandes->count() . "\n";
    echo "Total points gagnés selon commandes: {$totalPointsGagnesCommandes}\n";
    echo "Points actuels client: {$client->points_fidelite}\n";
    echo "Points carte fidélité: " . ($carte ? $carte->points_accumulated : 'N/A') . "\n";
    echo "MANQUANT: " . ($totalPointsGagnesCommandes - $client->points_fidelite) . " points\n";
    
} else {
    echo "Client non trouvé\n";
}