<?php

namespace App\Http\Controllers\Franchise;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\CommandeDetail;
use App\Models\Produit;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommandeController extends Controller
{
    public function index(Request $request)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        $query = Commande::with(['details.produit', 'entrepot'])
            ->where('franchise_id', $franchise->id);

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('date_commande', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date_commande', '<=', $request->date_fin);
        }

        $commandes = $query->orderBy('date_commande', 'desc')->paginate(15);

        $stats = [
            'total_commandes' => Commande::where('franchise_id', $franchise->id)->count(),
            'commandes_mois' => Commande::where('franchise_id', $franchise->id)
                ->whereMonth('date_commande', now()->month)
                ->whereYear('date_commande', now()->year)
                ->count(),
            'en_attente' => Commande::where('franchise_id', $franchise->id)
                ->where('statut', 'en_attente')
                ->count(),
            'montant_mois' => Commande::where('franchise_id', $franchise->id)
                ->whereMonth('date_commande', now()->month)
                ->whereYear('date_commande', now()->year)
                ->sum('montant_total'),
        ];

        return view('franchise.commandes.index', compact('commandes', 'stats', 'franchise'));
    }

    public function create()
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        $produits = Produit::where('actif', true)->get();
        $stock = [];
        
        if ($franchise->entrepot_id) {
            $stock = Stock::where('entrepot_id', $franchise->entrepot_id)
                ->with('produit')
                ->get()
                ->keyBy('produit_id');
        }

        // Récupérer tous les entrepôts pour le choix de retrait
        $entrepots = \App\Models\Entrepot::where('actif', true)->get();

        return view('franchise.commandes.create', compact('produits', 'stock', 'franchise', 'entrepots'));
    }

    public function store(Request $request)
    {
        // Debug logging
        \Log::info('COMMANDE STORE - Début', [
            'method' => $request->method(),
            'all_data' => $request->all(),
            'user_id' => auth()->id(),
        ]);
        
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            \Log::error('COMMANDE STORE - Pas de franchise pour user', ['user_id' => auth()->id()]);
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        \Log::info('COMMANDE STORE - Franchise trouvée', ['franchise_id' => $franchise->id]);

        try {
            $request->validate([
                'date_livraison_prevue' => 'required|date|after:' . now()->addDays(6)->format('Y-m-d'),
                'mode_livraison' => 'required|in:livraison_camion,retrait_entrepot',
                'adresse_livraison' => 'required_if:mode_livraison,livraison_camion|nullable|string|max:500',
                'entrepot_retrait_id' => 'required_if:mode_livraison,retrait_entrepot|nullable|exists:entrepots,id',
                'produits' => 'required|array|min:1',
                'produits.*.id' => 'required|exists:produits,id',
                'produits.*.quantite' => 'required|integer|min:1',
                'produits.*.type_achat' => 'required|in:drivncook,libre',
            ]);
            \Log::info('COMMANDE STORE - Validation réussie');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('COMMANDE STORE - Erreur validation', ['errors' => $e->errors()]);
            throw $e;
        }

        try {
            DB::beginTransaction();

            $commande = new Commande();
            $commande->numero_commande = $commande->generateNumeroCommande();
            $commande->franchise_id = $franchise->id;
            $commande->entrepot_id = $franchise->entrepot_id ?? 1;
            $commande->date_commande = now();
            $commande->date_livraison_prevue = $request->date_livraison_prevue;
            $commande->mode_livraison = $request->mode_livraison;
            $commande->adresse_livraison = $request->mode_livraison === 'livraison_camion' ? $request->adresse_livraison : null;
            $commande->entrepot_retrait_id = $request->mode_livraison === 'retrait_entrepot' ? $request->entrepot_retrait_id : null;
            $commande->statut = 'en_attente';
            $commande->notes = $request->notes;
            // Initialiser les montants à 0 (seront mis à jour après)
            $commande->montant_total = 0;
            $commande->montant_drivncook = 0;
            $commande->montant_libre = 0;
            $commande->save();

            $montantTotal = 0;
            $montantDrivnCook = 0;
            $montantLibre = 0;

            foreach ($request->produits as $item) {
                $produit = Produit::findOrFail($item['id']);
                $prixUnitaire = $item['type_achat'] === 'drivncook' 
                    ? $produit->prix_franchise 
                    : $produit->prix_libre;
                
                $prixTotal = $prixUnitaire * $item['quantite'];
                
                CommandeDetail::create([
                    'commande_id' => $commande->id,
                    'produit_id' => $item['id'],
                    'quantite' => $item['quantite'],
                    'prix_unitaire' => $prixUnitaire,
                    'prix_total' => $prixTotal,
                    'type_achat' => $item['type_achat'],
                ]);

                $montantTotal += $prixTotal;
                
                if ($item['type_achat'] === 'drivncook') {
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

            DB::commit();

            return redirect()->route('franchise.commandes.show', $commande)
                ->with('success', 'Commande créée avec succès.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la création de la commande: ' . $e->getMessage());
        }
    }

    public function show(Commande $commande)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise || $commande->franchise_id !== $franchise->id) {
            abort(403, 'Accès non autorisé.');
        }

        $commande->load(['details.produit', 'entrepot', 'entrepotRetrait']);

        return view('franchise.commandes.show', compact('commande', 'franchise'));
    }

    public function edit(Commande $commande)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise || $commande->franchise_id !== $franchise->id) {
            abort(403, 'Accès non autorisé.');
        }

        if ($commande->statut !== 'en_attente') {
            return redirect()->back()
                ->with('error', 'Seules les commandes en attente peuvent être modifiées.');
        }

        $produits = Produit::where('actif', true)->get();
        $stock = [];
        
        if ($franchise->entrepot_id) {
            $stock = Stock::where('entrepot_id', $franchise->entrepot_id)
                ->with('produit')
                ->get()
                ->keyBy('produit_id');
        }

        // Récupérer tous les entrepôts pour le choix de retrait
        $entrepots = \App\Models\Entrepot::where('actif', true)->get();

        $commande->load(['details.produit']);

        return view('franchise.commandes.edit', compact('commande', 'produits', 'stock', 'franchise', 'entrepots'));
    }

    public function update(Request $request, Commande $commande)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise || $commande->franchise_id !== $franchise->id) {
            abort(403, 'Accès non autorisé.');
        }

        if ($commande->statut !== 'en_attente') {
            return redirect()->back()
                ->with('error', 'Seules les commandes en attente peuvent être modifiées.');
        }

        try {
            $request->validate([
                'date_livraison_prevue' => 'required|date|after:' . now()->addDays(6)->format('Y-m-d'),
                'mode_livraison' => 'required|in:livraison_camion,retrait_entrepot',
                'adresse_livraison' => 'required_if:mode_livraison,livraison_camion|nullable|string|max:500',
                'entrepot_retrait_id' => 'required_if:mode_livraison,retrait_entrepot|nullable|exists:entrepots,id',
                'produits' => 'required|array|min:1',
                'produits.*.id' => 'required|exists:produits,id',
                'produits.*.quantite' => 'required|integer|min:1',
                'produits.*.type_achat' => 'required|in:drivncook,libre',
            ]);

            DB::beginTransaction();

            // Supprimer les anciens détails
            $commande->details()->delete();

            // Mettre à jour les informations de la commande
            $commande->update([
                'date_livraison_prevue' => $request->date_livraison_prevue,
                'mode_livraison' => $request->mode_livraison,
                'adresse_livraison' => $request->mode_livraison === 'livraison_camion' ? $request->adresse_livraison : null,
                'notes' => $request->notes,
            ]);

            $montantTotal = 0;
            $montantDrivnCook = 0;
            $montantLibre = 0;

            // Recréer les détails
            foreach ($request->produits as $produitData) {
                $produit = Produit::find($produitData['id']);
                
                if ($produitData['type_achat'] === 'drivncook') {
                    $prixUnitaire = $produit->prix_franchise;
                    $montantDrivnCook += $produitData['quantite'] * $prixUnitaire;
                } else {
                    $prixUnitaire = $produit->prix_libre;
                    $montantLibre += $produitData['quantite'] * $prixUnitaire;
                }
                
                $prixTotal = $produitData['quantite'] * $prixUnitaire;
                $montantTotal += $prixTotal;

                CommandeDetail::create([
                    'commande_id' => $commande->id,
                    'produit_id' => $produitData['id'],
                    'quantite' => $produitData['quantite'],
                    'prix_unitaire' => $prixUnitaire,
                    'prix_total' => $prixTotal,
                    'type_achat' => $produitData['type_achat']
                ]);
            }

            // Mettre à jour les montants
            $commande->update([
                'montant_total' => $montantTotal,
                'montant_drivncook' => $montantDrivnCook,
                'montant_libre' => $montantLibre,
            ]);

            DB::commit();

            return redirect()->route('franchise.commandes.index')
                ->with('success', 'Commande modifiée avec succès.');

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Erreur modification commande', ['error' => $e->getMessage()]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la modification de la commande.')
                ->withInput();
        }
    }

    public function destroy(Commande $commande)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise || $commande->franchise_id !== $franchise->id) {
            abort(403, 'Accès non autorisé.');
        }

        if ($commande->statut !== 'en_attente') {
            return redirect()->back()
                ->with('error', 'Seules les commandes en attente peuvent être supprimées.');
        }

        try {
            DB::beginTransaction();
            
            // Supprimer les détails de la commande
            $commande->details()->delete();
            
            // Supprimer la commande
            $commande->delete();
            
            DB::commit();

            return redirect()->route('franchise.commandes.index')
                ->with('success', 'Commande supprimée avec succès.');
                
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Erreur suppression commande', ['error' => $e->getMessage()]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression de la commande.');
        }
    }
}