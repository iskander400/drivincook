<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Franchise;
use App\Models\Commande;
use App\Models\CommandeDetail;
use App\Models\Vente;
use App\Models\VenteDetail;
use App\Models\Produit;
use Carbon\Carbon;

class CommandeTestSeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer la première franchise active
        $franchise = Franchise::where('actif', true)->first();
        
        if (!$franchise) {
            echo "Aucune franchise active trouvée. Veuillez d'abord créer une franchise.\n";
            return;
        }

        $produits = Produit::where('actif', true)->take(5)->get();
        
        if ($produits->count() < 3) {
            echo "Il faut au moins 3 produits actifs pour créer des données de test.\n";
            return;
        }

        echo "Création de données de test pour la franchise: {$franchise->nom_entreprise}\n";

        // Créer des commandes sur les 3 derniers mois
        for ($mois = 2; $mois >= 0; $mois--) {
            $dateDebut = now()->subMonths($mois)->startOfMonth();
            $dateFin = now()->subMonths($mois)->endOfMonth();
            
            // Créer 5-8 commandes par mois
            $nombreCommandes = rand(5, 8);
            
            for ($i = 0; $i < $nombreCommandes; $i++) {
                $dateCommande = Carbon::createFromTimestamp(
                    rand($dateDebut->timestamp, $dateFin->timestamp)
                );
                
                $commande = new Commande();
                $commande->numero_commande = $commande->generateNumeroCommande();
                $commande->franchise_id = $franchise->id;
                $commande->entrepot_id = $franchise->entrepot_id ?? 1;
                $commande->date_commande = $dateCommande;
                $commande->date_livraison_prevue = $dateCommande->copy()->addDays(rand(1, 5));
                $commande->statut = 'livree'; // Utiliser uniquement le statut autorisé
                $commande->notes = rand(0, 1) ? 'Commande de test générée automatiquement' : null;
                $commande->montant_total = 0;
                $commande->montant_drivncook = 0;
                $commande->montant_libre = 0;
                $commande->save();

                $montantTotal = 0;
                $montantDrivnCook = 0;
                $montantLibre = 0;

                // Ajouter 2-5 produits par commande
                $nombreProduits = rand(2, 5);
                $produitsCommande = $produits->random($nombreProduits);
                
                foreach ($produitsCommande as $produit) {
                    $quantite = rand(1, 10);
                    
                    // 70% de chance d'achat DrivnCook pour respecter globalement les 80%
                    $typeAchat = rand(1, 10) <= 7 ? 'drivncook' : 'libre';
                    
                    // Utiliser prix_unitaire avec une réduction pour DrivnCook
                    $prixUnitaire = $typeAchat === 'drivncook' 
                        ? $produit->prix_unitaire * 0.8  // Prix franchisé avec 20% de réduction
                        : $produit->prix_unitaire;
                    
                    $prixTotal = $prixUnitaire * $quantite;
                    
                    CommandeDetail::create([
                        'commande_id' => $commande->id,
                        'produit_id' => $produit->id,
                        'quantite' => $quantite,
                        'prix_unitaire' => $prixUnitaire,
                        'prix_total' => $prixTotal,
                        'type_achat' => $typeAchat,
                    ]);

                    $montantTotal += $prixTotal;
                    
                    if ($typeAchat === 'drivncook') {
                        $montantDrivnCook += $prixTotal;
                    } else {
                        $montantLibre += $prixTotal;
                    }
                }

                $commande->update([
                    'montant_total' => $montantTotal,
                    'montant_drivncook' => $montantDrivnCook,
                    'montant_libre' => $montantLibre,
                ]);
            }
        }

        // Créer des ventes sur les 3 derniers mois
        for ($mois = 2; $mois >= 0; $mois--) {
            $dateDebut = now()->subMonths($mois)->startOfMonth();
            $dateFin = now()->subMonths($mois)->endOfMonth();
            
            // Créer 15-25 ventes par mois
            $nombreVentes = rand(15, 25);
            
            for ($i = 0; $i < $nombreVentes; $i++) {
                $dateVente = Carbon::createFromTimestamp(
                    rand($dateDebut->timestamp, $dateFin->timestamp)
                );
                
                $vente = new Vente();
                $vente->numero_vente = $vente->generateNumeroVente();
                $vente->franchise_id = $franchise->id;
                $vente->date_vente = $dateVente;
                $vente->client_nom = collect(['Jean Dupont', 'Marie Martin', 'Pierre Durand', 'Sophie Bernard', null])->random();
                $vente->client_telephone = rand(0, 1) ? '0123456789' : null;
                $vente->mode_paiement = collect(['especes', 'carte', 'cheque', 'virement'])->random();
                $vente->notes = rand(0, 1) ? 'Vente de test générée automatiquement' : null;
                $vente->montant_total = 0;
                $vente->save();

                $montantTotal = 0;

                // Ajouter 1-4 produits par vente
                $nombreProduits = rand(1, 4);
                $produitsVente = $produits->random($nombreProduits);
                
                foreach ($produitsVente as $produit) {
                    $quantite = rand(1, 5);
                    
                    // Prix de vente avec marge (prix unitaire + 20-50%)
                    $marge = rand(120, 150) / 100;
                    $prixVente = $produit->prix_unitaire * $marge;
                    $prixTotal = $prixVente * $quantite;
                    
                    VenteDetail::create([
                        'vente_id' => $vente->id,
                        'produit_id' => $produit->id,
                        'quantite' => $quantite,
                        'prix_unitaire' => $prixVente,
                        'prix_total' => $prixTotal,
                    ]);

                    $montantTotal += $prixTotal;
                }

                $vente->update(['montant_total' => $montantTotal]);
            }
        }

        echo "Données de test créées avec succès !\n";
        echo "- Commandes créées sur les 3 derniers mois\n";
        echo "- Ventes créées sur les 3 derniers mois\n";
        echo "- Le ratio 80/20 devrait être globalement respecté\n";
    }
}