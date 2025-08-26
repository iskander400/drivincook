<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "🔍 VÉRIFICATION DE LA NOUVELLE COMMANDE\n\n";

// Chercher la commande spécifique (avec et sans #)
$commande = \App\Models\CommandeClient::where('numero_commande', 'CLI202508240001')->first();
if (!$commande) {
    $commande = \App\Models\CommandeClient::where('numero_commande', '#CLI202508240001')->first();
}

if ($commande) {
    echo "Commande trouvée:\n";
    echo "- ID: {$commande->id}\n";
    echo "- Numéro: {$commande->numero_commande}\n";
    echo "- Statut: {$commande->statut}\n";
    echo "- Statut paiement: {$commande->statut_paiement}\n";
    echo "- Points gagnés: {$commande->points_fidelite_gagnes}\n";
    echo "- Client ID: {$commande->client_id}\n";
    echo "- Créée le: {$commande->created_at}\n";
    echo "- Mise à jour le: {$commande->updated_at}\n\n";
    
    // Vérifier les points du client après cette commande
    $client = $commande->client;
    echo "État du client:\n";
    echo "- Points fidélité: {$client->points_fidelite}\n";
    
    // Vérifier si la carte fidélité a été mise à jour
    $carte = $client->carteFidelite;
    if ($carte) {
        echo "- Carte points cumulés: {$carte->points_accumulated}\n";
        echo "- Carte points disponibles: {$carte->points_available}\n";
    }
    
    // Calculer le total attendu
    $totalCommandesPoints = $client->commandesClients()
        ->where('points_fidelite_gagnes', '>', 0)
        ->sum('points_fidelite_gagnes');
    
    echo "\n📊 VÉRIFICATION:\n";
    echo "Total théorique selon toutes les commandes: {$totalCommandesPoints}\n";
    echo "Points actuels client: {$client->points_fidelite}\n";
    echo "Différence: " . ($totalCommandesPoints - $client->points_fidelite) . "\n\n";
    
    // Si cette commande n'a pas de points, essayer de les attribuer manuellement
    if ($commande->points_fidelite_gagnes == 0) {
        echo "⚠️ Cette commande n'a pas de points attribués.\n";
        echo "🔧 Attribution manuelle des points...\n";
        
        $pointsAttribues = $commande->attribuerPointsFidelite();
        if ($pointsAttribues > 0) {
            echo "✅ {$pointsAttribues} points attribués avec succès!\n";
            
            // Recharger pour voir le résultat
            $commande->refresh();
            $client->refresh();
            echo "Nouveau total client: {$client->points_fidelite}\n";
        } else {
            echo "❌ Aucun point attribué. Vérification des conditions...\n";
            echo "- Statut requis: confirmee, en_preparation, prete, recuperee\n";
            echo "- Statut actuel: {$commande->statut}\n";
            echo "- Paiement requis: paye\n";
            echo "- Paiement actuel: {$commande->statut_paiement}\n";
            echo "- Points déjà gagnés: {$commande->points_fidelite_gagnes}\n";
        }
    } else {
        echo "✅ Cette commande a déjà {$commande->points_fidelite_gagnes} points attribués.\n";
    }
    
} else {
    echo "❌ Commande #CLI202508240001 non trouvée\n";
    
    // Chercher les dernières commandes du client
    $client = \App\Models\Client::where('email', 'onfanda2@gmail.com')->first();
    if ($client) {
        echo "\nDernières commandes de onfanda2@gmail.com:\n";
        $dernieresCommandes = $client->commandesClients()
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();
        
        foreach ($dernieresCommandes as $cmd) {
            echo "- {$cmd->numero_commande} | {$cmd->statut} | {$cmd->statut_paiement} | Points: {$cmd->points_fidelite_gagnes}\n";
        }
    }
}