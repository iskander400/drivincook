<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Camion;
use App\Models\Menu;
use App\Models\Plat;
use App\Models\CommandeClient;
use App\Models\CommandeClientItem;
use App\Models\CarteFidelite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class CommandeController extends Controller
{
    // Le middleware auth:client est appliqué via les routes

    // ======= ÉTAPE 1: CHOISIR UN CAMION =======
    public function etape1()
    {
        $camions = Camion::with(['franchise'])
                         ->where('statut', 'en_mission')
                         ->where('en_service', true)
                         ->whereNotNull('franchise_id')
                         ->get();
        
        return view('client.commande.etape1', compact('camions'));
    }

    public function choisirCamion(Request $request)
    {
        $camion = Camion::findOrFail($request->camion_id);
        
        // Vérifier que le camion est en mission et disponible
        if ($camion->statut !== 'en_mission' || !$camion->en_service || !$camion->isOpenNow()) {
            return redirect()->back()->with('error', 'Ce camion n\'est pas disponible pour les commandes actuellement.');
        }

        // Stocker le camion choisi en session
        Session::put('commande.camion_id', $camion->id);
        Session::put('commande.etape', 2);

        return redirect()->route('client.commande.etape2');
    }

    // ======= ÉTAPE 2: CATALOGUE DES PLATS =======
    public function etape2()
    {
        $camionId = Session::get('commande.camion_id');
        if (!$camionId) {
            return redirect()->route('client.commande.etape1')
                           ->with('error', 'Veuillez d\'abord choisir un camion.');
        }

        $camion = Camion::with(['franchise'])->findOrFail($camionId);
        
        // Récupérer les menus et plats du camion via la franchise
        $menus = Menu::with(['plats' => function($query) {
                        $query->where('disponible', true);
                    }])
                    ->where('franchise_id', $camion->franchise_id)
                    ->where('actif', true)
                    ->get();

        // Récupérer les plats populaires via les menus de la franchise
        $platsPopulaires = Plat::whereHas('menu', function($query) use ($camion) {
                                $query->where('franchise_id', $camion->franchise_id)
                                      ->where('actif', true);
                            })
                            ->where('disponible', true)
                            ->where('populaire', true)
                            ->limit(6)
                            ->get();

        return view('client.commande.etape2', compact('camion', 'menus', 'platsPopulaires'));
    }

    // ======= ÉTAPE 3: GESTION DU PANIER =======
    public function etape3()
    {
        $camionId = Session::get('commande.camion_id');
        if (!$camionId) {
            return redirect()->route('client.commande.etape1')
                           ->with('error', 'Veuillez d\'abord choisir un camion.');
        }

        $panierRaw = Session::get('panier', []);
        if (empty($panierRaw)) {
            return redirect()->route('client.commande.etape2')
                           ->with('error', 'Votre panier est vide.');
        }

        // Normaliser la structure du panier
        $panier = $this->normaliserPanier($panierRaw);
        if (empty($panier)) {
            return redirect()->route('client.commande.etape2')
                           ->with('error', 'Votre panier est vide.');
        }

        $camion = Camion::with(['franchise'])->findOrFail($camionId);
        $total = $this->calculerTotalPanier($panierRaw);

        return view('client.commande.etape3', compact('camion', 'panier', 'total'));
    }

    // ======= ÉTAPE 4: SÉLECTION DU CRÉNEAU =======
    public function etape4()
    {
        $camionId = Session::get('commande.camion_id');
        $panierRaw = Session::get('panier', []);
        
        if (!$camionId || empty($panierRaw)) {
            return redirect()->route('client.commande.etape1')
                           ->with('error', 'Veuillez recommencer le processus de commande.');
        }

        // Normaliser la structure du panier
        $panier = $this->normaliserPanier($panierRaw);
        if (empty($panier)) {
            return redirect()->route('client.commande.etape1')
                           ->with('error', 'Votre panier est vide.');
        }

        $camion = Camion::with(['franchise'])->findOrFail($camionId);
        $total = $this->calculerTotalPanier($panierRaw);

        return view('client.commande.etape4', compact('camion', 'panier', 'total'));
    }

    public function selectionnerCreneau(Request $request)
    {
        $request->validate([
            'date_retrait' => 'required|date|after_or_equal:today|before_or_equal:' . date('Y-m-d', strtotime('+7 days')),
            'heure_retrait' => 'required|date_format:H:i',
            'type_retrait' => 'required|in:retrait_camion,livraison',
            'notes_client' => 'nullable|string|max:500'
        ]);

        // Vérifier que l'heure est valide (au moins 1h à l'avance pour aujourd'hui)
        $dateTime = \Carbon\Carbon::createFromFormat('Y-m-d H:i', $request->date_retrait . ' ' . $request->heure_retrait);
        $now = \Carbon\Carbon::now();

        if ($request->date_retrait === $now->format('Y-m-d')) {
            // Pour aujourd'hui, vérifier que c'est au moins 1h à l'avance
            if ($dateTime->lessThanOrEqualTo($now->addHour())) {
                return redirect()->back()
                              ->withInput()
                              ->with('error', 'Veuillez sélectionner un horaire au moins 1 heure à l\'avance.');
            }
        }

        // Vérifier les horaires du camion
        $camionId = Session::get('commande.camion_id');
        if ($camionId) {
            $camion = Camion::find($camionId);
            if ($camion) {
                $heureOuverture = \Carbon\Carbon::createFromFormat('H:i:s', $camion->heure_ouverture);
                $heureFermeture = \Carbon\Carbon::createFromFormat('H:i:s', $camion->heure_fermeture);
                $heureCommande = \Carbon\Carbon::createFromFormat('H:i', $request->heure_retrait);

                if ($heureCommande->lessThan($heureOuverture) || $heureCommande->greaterThanOrEqualTo($heureFermeture)) {
                    return redirect()->back()
                                  ->withInput()
                                  ->with('error', 'L\'horaire sélectionné n\'est pas dans les heures d\'ouverture du camion (' . 
                                         substr($camion->heure_ouverture, 0, 5) . ' - ' . 
                                         substr($camion->heure_fermeture, 0, 5) . ').');
                }
            }
        }

        // Stocker les informations du créneau
        Session::put('commande.date_retrait', $request->date_retrait);
        Session::put('commande.heure_retrait', $request->heure_retrait);
        Session::put('commande.type_retrait', $request->type_retrait);
        Session::put('commande.notes_client', $request->notes_client);
        Session::put('commande.etape', 5);

        return redirect()->route('client.commande.etape5');
    }

    // ======= ÉTAPE 5: PAIEMENT ET CONFIRMATION =======
    public function etape5()
    {
        $camionId = Session::get('commande.camion_id');
        $panierRaw = Session::get('panier', []);
        
        if (!$camionId || empty($panierRaw) || !Session::has('commande.date_retrait')) {
            return redirect()->route('client.commande.etape1')
                           ->with('error', 'Veuillez recommencer le processus de commande.');
        }

        // Normaliser la structure du panier
        $panier = $this->normaliserPanier($panierRaw);
        if (empty($panier)) {
            return redirect()->route('client.commande.etape1')
                           ->with('error', 'Votre panier est vide.');
        }

        $camion = Camion::with(['franchise'])->findOrFail($camionId);
        $client = Auth::guard('client')->user();
        $carteFidelite = $client->getOuCreerCarteFidelite();
        
        $total = $this->calculerTotalPanier($panierRaw);
        $pointsDisponibles = $carteFidelite ? $carteFidelite->points_disponibles : 0;
        $reductionMaxPossible = min(floor($pointsDisponibles / 10), $total * 0.2); // Max 20% de réduction

        $recapitulatif = [
            'camion' => $camion,
            'panier' => $panier,
            'date_retrait' => Session::get('commande.date_retrait'),
            'heure_retrait' => Session::get('commande.heure_retrait'),
            'type_retrait' => Session::get('commande.type_retrait'),
            'notes_client' => Session::get('commande.notes_client'),
            'lieu_retrait' => $this->determinerLieuRetrait($camion, Session::get('commande.type_retrait')),
            'total' => $total,
            'points_disponibles' => $pointsDisponibles,
            'reduction_max_possible' => $reductionMaxPossible
        ];

        return view('client.commande.etape5', compact('recapitulatif'));
    }

    public function confirmerCommande(Request $request)
    {
        $request->validate([
            'mode_paiement' => 'required|in:carte,especes,paypal',
            'points_utilises' => 'nullable|integer|min:0'
        ]);

        $client = Auth::guard('client')->user();
        
        // S'assurer que le client a une carte de fidélité
        $carteFidelite = $client->getOuCreerCarteFidelite();
        
        $camionId = Session::get('commande.camion_id');
        $panierRaw = Session::get('panier', []);
        
        if (!$camionId || empty($panierRaw)) {
            return redirect()->route('client.commande.etape1')
                           ->with('error', 'Session expirée. Veuillez recommencer.');
        }

        // Normaliser la structure du panier
        $panier = $this->normaliserPanier($panierRaw);
        if (empty($panier)) {
            return redirect()->route('client.commande.etape1')
                           ->with('error', 'Votre panier est vide.');
        }

        try {
            // Créer la commande
            $commande = new CommandeClient();
            $commande->numero_commande = $commande->generateNumeroCommande();
            $commande->client_id = $client->id;
            $commande->camion_id = $camionId;
            $commande->statut = 'en_attente'; // IMPORTANT: Définir le statut explicitement
            $commande->date_retrait = Session::get('commande.date_retrait');
            $commande->heure_retrait = Session::get('commande.heure_retrait');
            $commande->type_retrait = Session::get('commande.type_retrait');
            $commande->notes_client = Session::get('commande.notes_client');
            $commande->lieu_retrait = $this->determinerLieuRetrait(
                Camion::find($camionId), 
                Session::get('commande.type_retrait')
            );
            $commande->mode_paiement = $request->mode_paiement;
            
            // Calculs financiers
            $montantTotal = $this->calculerTotalPanier($panierRaw);
            $pointsUtilises = min($request->points_utilises ?? 0, $carteFidelite->points_available ?? 0);
            $reduction = floor($pointsUtilises / 10); // 10 points = 1€
            $montantFinal = max(0, $montantTotal - $reduction);
            
            $commande->montant_total = $montantTotal;
            $commande->montant_reduction = $reduction;
            $commande->montant_final = $montantFinal;
            $commande->points_fidelite_utilises = $pointsUtilises;
            $commande->points_fidelite_gagnes = $commande->calculerPointsFidelite();
            
            if ($request->mode_paiement === 'especes') {
                $commande->statut_paiement = 'en_attente';
            } else {
                $commande->statut_paiement = 'paye'; // Simulation paiement immédiat
            }
            
            $commande->save();

            // Créer les items de commande
            foreach ($panier as $item) {
                CommandeClientItem::create([
                    'commande_client_id' => $commande->id,
                    'plat_id' => $item['plat_id'],
                    'quantite' => $item['quantite'],
                    'prix_unitaire' => $item['prix'],
                    'prix_total' => $item['prix'] * $item['quantite'],
                    'notes_speciales' => $item['notes'] ?? $item['notes_speciales'] ?? null,
                ]);
            }

            // Utiliser les points de fidélité si nécessaire
            if ($pointsUtilises > 0) {
                $client->utiliserPoints($pointsUtilises);
            }

            // Nettoyer la session
            Session::forget(['panier', 'commande']);

            return redirect()->route('client.commande.confirmation', $commande)
                           ->with('success', 'Votre commande a été confirmée avec succès !');

        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Erreur lors de la création de la commande: ' . $e->getMessage());
        }
    }

    public function confirmation(CommandeClient $commandeClient)
    {
        // Vérifier que la commande appartient bien au client connecté
        if ($commandeClient->client_id !== Auth::guard('client')->id()) {
            abort(403);
        }

        $commandeClient->load(['items.plat', 'camion.franchise']);

        return view('client.commande.confirmation', compact('commandeClient'));
    }

    // ======= MÉTHODES UTILITAIRES =======
    private function calculerTotalPanier($panier)
    {
        if (empty($panier)) {
            return 0;
        }

        // Structure PanierController (avec 'items')
        if (isset($panier['items']) && is_array($panier['items'])) {
            return collect($panier['items'])->sum(function ($item) {
                return floatval($item['prix']) * intval($item['quantite']);
            });
        }
        
        // Structure simple (array d'items)
        return collect($panier)->sum(function ($item) {
            // Vérifier si $item est un array et contient les clés nécessaires
            if (is_array($item) && isset($item['prix']) && isset($item['quantite'])) {
                return floatval($item['prix']) * intval($item['quantite']);
            }
            
            // Si c'est un objet, essayer d'accéder aux propriétés
            if (is_object($item) && property_exists($item, 'prix') && property_exists($item, 'quantite')) {
                return floatval($item->prix) * intval($item->quantite);
            }
            
            // Si rien ne fonctionne, retourner 0 pour cet item
            return 0;
        });
    }

    private function normaliserPanier($panierRaw)
    {
        if (empty($panierRaw)) {
            return [];
        }

        // Si le panier a la structure PanierController (avec 'items')
        if (isset($panierRaw['items']) && is_array($panierRaw['items'])) {
            return array_values($panierRaw['items']); // Convertir en tableau indexé
        }

        // Si c'est déjà un tableau simple, le retourner tel quel
        return array_values($panierRaw);
    }

    private function genererCreneaux($camion)
    {
        $creneaux = [];
        $now = now();
        
        // Générer pour aujourd'hui et les 3 prochains jours
        for ($i = 0; $i < 4; $i++) {
            $date = $now->copy()->addDays($i);
            $dateStr = $date->format('Y-m-d');
            
            // Vérifier les horaires du camion
            $heureOuverture = \Carbon\Carbon::createFromFormat('H:i', substr($camion->heure_ouverture, 0, 5));
            $heureFermeture = \Carbon\Carbon::createFromFormat('H:i', substr($camion->heure_fermeture, 0, 5));
            
            // Ajuster pour aujourd'hui (au moins 1h à l'avance)
            if ($i === 0) {
                $heureMin = $now->copy()->addHour()->minute(0)->second(0);
                if ($heureMin->greaterThan($heureFermeture)) continue;
                $heureOuverture = $heureMin->greaterThan($heureOuverture) ? $heureMin : $heureOuverture;
            }
            
            $creneauxJour = [];
            $heureCourante = $heureOuverture->copy();
            $creneauId = 1;
            
            while ($heureCourante->lessThan($heureFermeture)) {
                $heureStr = $heureCourante->format('H:i');
                
                // Simuler la disponibilité (peut être étendu avec une vraie logique)
                $disponible = true;
                $tempsAttente = '5-10 min';
                $statutClass = 'disponible';
                $statutText = 'Disponible';
                
                // Simuler quelques créneaux occupés
                if (rand(1, 10) > 8) {
                    $disponible = false;
                    $statutClass = 'complet';
                    $statutText = 'Complet';
                    $tempsAttente = 'Non disponible';
                } elseif (rand(1, 10) > 7) {
                    $statutClass = 'bientot-complet';
                    $statutText = 'Bientôt complet';
                    $tempsAttente = '10-15 min';
                }
                
                $creneauxJour[] = [
                    'id' => $dateStr . '_' . $creneauId,
                    'heure' => $heureStr,
                    'disponible' => $disponible,
                    'temps_attente' => $tempsAttente,
                    'statut_class' => $statutClass,
                    'statut_text' => $statutText,
                ];
                
                $heureCourante->addMinutes(30); // Créneaux de 30 minutes
                $creneauId++;
            }
            
            if (!empty($creneauxJour)) {
                $creneaux[$dateStr] = $creneauxJour;
            }
        }
        
        return $creneaux;
    }

    private function determinerLieuRetrait($camion, $typeRetrait)
    {
        if ($typeRetrait === 'livraison') {
            return 'Livraison à domicile';
        }
        
        return $camion->adresse_actuelle ?: $camion->ville_actuelle;
    }
}