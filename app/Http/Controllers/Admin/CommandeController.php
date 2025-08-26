<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Franchise;
use App\Models\Stock;
use App\Models\Facture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommandeController extends Controller
{
    public function index(Request $request)
    {
        $query = Commande::with(['franchise', 'details'])
            ->whereHas('franchise', function($q) {
                $q->where('actif', true); // Seulement les franchises actives
            });

        // Filtres
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('franchise')) {
            $query->where('franchise_id', $request->franchise);
        }

        if ($request->filled('date')) {
            $query->whereDate('date_commande', $request->date);
        }

        $commandes = $query->orderBy('date_commande', 'desc')->paginate(15);

        // Statistiques (seulement franchises actives)
        $stats = [
            'commandes_jour' => Commande::whereHas('franchise', function($q) {
                $q->where('actif', true);
            })->whereDate('date_commande', today())->count(),
            
            'commandes_livrees' => Commande::whereHas('franchise', function($q) {
                $q->where('actif', true);
            })->where('statut', 'livree')->count(),
            
            'commandes_preparation' => Commande::whereHas('franchise', function($q) {
                $q->where('actif', true);
            })->whereIn('statut', ['en_attente', 'validee', 'preparee'])->count(),
            
            'ca_total' => Commande::whereHas('franchise', function($q) {
                $q->where('actif', true);
            })->where('statut', 'livree')->sum('montant_total'),
        ];

        $franchises = Franchise::where('actif', true)->get();

        return view('admin.commandes.index', compact('commandes', 'stats', 'franchises'));
    }

    public function show(Commande $commande)
    {
        $commande->load(['franchise', 'details.produit', 'entrepot', 'entrepotRetrait']);
        
        return view('admin.commandes.show', compact('commande'));
    }

    public function updateStatut(Request $request, Commande $commande)
    {
        $request->validate([
            'statut' => 'required|in:en_attente,validee,preparee,livree,annulee'
        ]);

        $ancienStatut = $commande->statut;
        $nouveauStatut = $request->statut;

        // Validation pour empêcher le retour en arrière des statuts
        if (!$this->validateStatusTransition($ancienStatut, $nouveauStatut)) {
            return redirect()->back()->with('error', 
                "Impossible de revenir du statut \"{$ancienStatut}\" vers \"{$nouveauStatut}\". " .
                "Les statuts ne peuvent qu'avancer dans le processus."
            );
        }

        try {
            DB::beginTransaction();

            // Si on passe de "en_attente" à "validee", déduire le stock ET créer la facture
            if ($ancienStatut === 'en_attente' && $nouveauStatut === 'validee') {
                $this->deduireStock($commande);
                $this->creerFactureCommande($commande);
            }
            
            // Si on annule une commande qui était validée, restaurer le stock
            if ($ancienStatut === 'validee' && $nouveauStatut === 'annulee') {
                $this->restaurerStock($commande);
            }

            $commande->update(['statut' => $nouveauStatut]);

            DB::commit();

            $message = 'Statut de la commande mis à jour.';
            if ($ancienStatut === 'en_attente' && $nouveauStatut === 'validee') {
                $message .= ' Le stock a été automatiquement déduit et la facture a été générée.';
            } elseif ($ancienStatut === 'validee' && $nouveauStatut === 'annulee') {
                $message .= ' Le stock a été restauré.';
            }

            return redirect()->back()->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Erreur lors de la mise à jour : ' . $e->getMessage());
        }
    }

    private function deduireStock(Commande $commande)
    {
        foreach ($commande->details as $detail) {
            $stock = Stock::where('entrepot_id', $commande->entrepot_id)
                         ->where('produit_id', $detail->produit_id)
                         ->first();

            if ($stock) {
                if ($stock->quantite_disponible < $detail->quantite) {
                    throw new \Exception("Stock insuffisant pour le produit {$detail->produit->nom}. Disponible: {$stock->quantite_disponible}, Demandé: {$detail->quantite}");
                }

                $stock->decrement('quantite_disponible', $detail->quantite);
                
                \Log::info("Stock déduit", [
                    'produit' => $detail->produit->nom,
                    'quantite_deduite' => $detail->quantite,
                    'stock_restant' => $stock->fresh()->quantite_disponible
                ]);
            } else {
                throw new \Exception("Aucun stock trouvé pour le produit {$detail->produit->nom} dans l'entrepôt.");
            }
        }
    }

    private function restaurerStock(Commande $commande)
    {
        foreach ($commande->details as $detail) {
            $stock = Stock::where('entrepot_id', $commande->entrepot_id)
                         ->where('produit_id', $detail->produit_id)
                         ->first();

            if ($stock) {
                $stock->increment('quantite_disponible', $detail->quantite);
                
                \Log::info("Stock restauré", [
                    'produit' => $detail->produit->nom,
                    'quantite_restauree' => $detail->quantite,
                    'stock_total' => $stock->fresh()->quantite_disponible
                ]);
            }
        }
    }

    private function creerFactureCommande(Commande $commande)
    {
        // Vérifier qu'il n'y a pas déjà une facture
        if ($commande->facture) {
            \Log::warning("Tentative de création d'une facture pour une commande qui en a déjà une", [
                'commande_id' => $commande->id,
                'facture_id' => $commande->facture->id
            ]);
            return;
        }

        $facture = Facture::creerFactureCommande($commande);
        
        \Log::info("Facture de commande créée", [
            'facture_numero' => $facture->numero_facture,
            'commande_numero' => $commande->numero_commande,
            'montant_ttc' => $facture->montant_ttc,
            'franchise' => $commande->franchise->nom_entreprise
        ]);
    }

    private function validateStatusTransition($ancienStatut, $nouveauStatut)
    {
        // Si le statut ne change pas, c'est autorisé
        if ($ancienStatut === $nouveauStatut) {
            return true;
        }

        // Définir l'ordre hiérarchique des statuts (plus le nombre est grand, plus le statut est avancé)
        $statutHierarchie = [
            'en_attente' => 1,
            'validee' => 2,
            'preparee' => 3,
            'livree' => 4,
            'annulee' => 0  // Statut spécial qui peut être appliqué à tout moment
        ];

        // Permettre l'annulation depuis n'importe quel statut
        if ($nouveauStatut === 'annulee') {
            return true;
        }

        // Empêcher de revenir depuis "annulee" vers un autre statut
        if ($ancienStatut === 'annulee') {
            return false;
        }

        // Empêcher de revenir en arrière dans le processus normal
        if ($statutHierarchie[$nouveauStatut] < $statutHierarchie[$ancienStatut]) {
            return false;
        }

        // Empêcher de sauter des étapes (sauf cas spéciaux)
        $differenceNiveau = $statutHierarchie[$nouveauStatut] - $statutHierarchie[$ancienStatut];
        if ($differenceNiveau > 1) {
            // Seules les transitions suivantes sont autorisées avec saut d'étape :
            // en_attente -> preparee (rare mais possible)
            // en_attente -> livree (livraison directe)
            if ($ancienStatut === 'en_attente' && in_array($nouveauStatut, ['preparee', 'livree'])) {
                return true;
            }
            return false;
        }

        return true;
    }
}