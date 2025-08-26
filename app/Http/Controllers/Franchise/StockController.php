<?php

namespace App\Http\Controllers\Franchise;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use App\Models\CommandeDetail;
use App\Models\VenteDetail;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        // Récupérer tous les produits qui ont été commandés ou vendus par la franchise
        $produitsCommandes = CommandeDetail::whereHas('commande', function($q) use ($franchise) {
            $q->where('franchise_id', $franchise->id)
              ->where('statut', 'livree'); // Seules les commandes livrées
        })->pluck('produit_id')->unique();

        $produitsVendus = VenteDetail::whereHas('vente', function($q) use ($franchise) {
            $q->where('franchise_id', $franchise->id);
        })->pluck('produit_id')->unique();

        $produitsIds = $produitsCommandes->merge($produitsVendus)->unique();

        // Récupérer les produits concernés
        $query = Produit::whereIn('id', $produitsIds);

        // Filtres
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', '%' . $search . '%')
                  ->orWhere('reference', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('categorie', $request->category);
        }

        $produits = $query->where('actif', true)->get();

        // Calculer le stock réel pour chaque produit
        $stocks = collect();
        foreach ($produits as $produit) {
            // Quantités livrées (entrées en stock)
            $quantiteLivree = CommandeDetail::whereHas('commande', function($q) use ($franchise) {
                $q->where('franchise_id', $franchise->id)
                  ->where('statut', 'livree'); // Seules les commandes livrées augmentent le stock
            })->where('produit_id', $produit->id)->sum('quantite');

            // Quantités vendues (sorties de stock)
            $quantiteVendue = VenteDetail::whereHas('vente', function($q) use ($franchise) {
                $q->where('franchise_id', $franchise->id);
            })->where('produit_id', $produit->id)->sum('quantite');

            // Stock réel = Livré - Vendu
            $stockReel = $quantiteLivree - $quantiteVendue;

            $stock = (object) [
                'id' => $produit->id,
                'produit' => $produit,
                'quantite_disponible' => $stockReel,
                'quantite_livree' => $quantiteLivree,
                'quantite_vendue' => $quantiteVendue,
                'seuil_alerte' => 5, // Seuil par défaut
            ];

            // Appliquer les filtres de statut
            if ($request->filled('statut')) {
                if ($request->statut === 'stock_bas' && $stockReel > 5) {
                    continue;
                }
                if ($request->statut === 'rupture' && $stockReel > 0) {
                    continue;
                }
            }

            $stocks->push($stock);
        }

        // Statistiques
        $stats = [
            'total_produits' => $stocks->count(),
            'stock_bas' => $stocks->filter(function($stock) { 
                return $stock->quantite_disponible <= $stock->seuil_alerte; 
            })->count(),
            'rupture_stock' => $stocks->filter(function($stock) { 
                return $stock->quantite_disponible <= 0; 
            })->count(),
            'valeur_totale' => $stocks->sum(function($stock) {
                return $stock->quantite_disponible * $stock->produit->prix_unitaire;
            }),
        ];

        // Pagination manuelle
        $page = $request->get('page', 1);
        $perPage = 15;
        $offset = ($page - 1) * $perPage;
        $stocksPaginated = $stocks->slice($offset, $perPage);
        
        $stocks = new \Illuminate\Pagination\LengthAwarePaginator(
            $stocksPaginated,
            $stocks->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        // Catégories pour le filtre
        $categories = Produit::select('categorie')
                            ->distinct()
                            ->whereNotNull('categorie')
                            ->where('categorie', '!=', '')
                            ->pluck('categorie')
                            ->filter();

        return view('franchise.stock.index', compact('stocks', 'stats', 'categories', 'franchise'));
    }

    public function show($id)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        $produit = Produit::findOrFail($id);
        
        // Calculer le stock pour ce produit
        $quantiteLivree = CommandeDetail::whereHas('commande', function($q) use ($franchise) {
            $q->where('franchise_id', $franchise->id)
              ->where('statut', 'livree'); // Seules les commandes livrées
        })->where('produit_id', $produit->id)->sum('quantite');

        $quantiteVendue = VenteDetail::whereHas('vente', function($q) use ($franchise) {
            $q->where('franchise_id', $franchise->id);
        })->where('produit_id', $produit->id)->sum('quantite');

        $stockReel = $quantiteLivree - $quantiteVendue;

        $stock = (object) [
            'id' => $produit->id,
            'produit' => $produit,
            'quantite_disponible' => $stockReel,
            'quantite_livree' => $quantiteLivree,
            'quantite_vendue' => $quantiteVendue,
            'seuil_alerte' => 5,
        ];

        // Historique des commandes pour ce produit
        $historique = CommandeDetail::whereHas('commande', function($q) use ($franchise) {
            $q->where('franchise_id', $franchise->id);
        })->where('produit_id', $produit->id)
          ->with(['commande'])
          ->orderBy('created_at', 'desc')
          ->limit(10)
          ->get();

        return view('franchise.stock.show', compact('stock', 'historique', 'franchise'));
    }

    public function rapport()
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        // Produits en stock bas
        $produits = Produit::where('actif', true)->get();
        $stocksBas = collect();
        $rupturesStock = collect();

        foreach ($produits as $produit) {
            $quantiteLivree = CommandeDetail::whereHas('commande', function($q) use ($franchise) {
                $q->where('franchise_id', $franchise->id)
                  ->where('statut', 'livree'); // Seules les commandes livrées
            })->where('produit_id', $produit->id)->sum('quantite');

            $quantiteVendue = VenteDetail::whereHas('vente', function($q) use ($franchise) {
                $q->where('franchise_id', $franchise->id);
            })->where('produit_id', $produit->id)->sum('quantite');

            $stockReel = $quantiteLivree - $quantiteVendue;

            $stock = (object) [
                'produit' => $produit,
                'quantite_disponible' => $stockReel,
                'quantite_livree' => $quantiteLivree,
                'quantite_vendue' => $quantiteVendue,
                'seuil_alerte' => 5,
            ];

            if ($stockReel <= 0) {
                $rupturesStock->push($stock);
            } elseif ($stockReel <= 5) {
                $stocksBas->push($stock);
            }
        }

        // Commandes récentes
        $commandesRecentes = $franchise->commandes()
                                     ->with(['details.produit'])
                                     ->orderBy('created_at', 'desc')
                                     ->limit(10)
                                     ->get();

        return view('franchise.stock.rapport', compact('stocksBas', 'rupturesStock', 'commandesRecentes', 'franchise'));
    }
}