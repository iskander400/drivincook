<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Entrepot;
use App\Models\Stock;
use App\Models\Produit;
use Illuminate\Http\Request;

class EntrepotController extends Controller
{
    public function index()
    {
        $entrepots = Entrepot::withCount(['stocks', 'franchises'])->get();
        
        // Statistiques
        $stats = [
            'total' => Entrepot::count(),
            'actifs' => Entrepot::where('actif', true)->count(),
            'total_stocks' => Stock::sum('quantite_disponible'),
            'alertes' => Stock::whereRaw('quantite_disponible <= seuil_alerte')->count(),
        ];

        return view('admin.entrepots.index', compact('entrepots', 'stats'));
    }

    public function create()
    {
        return view('admin.entrepots.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'ville' => 'required|string|max:100',
            'code_postal' => 'required|string|max:10',
            'telephone' => 'nullable|string|max:20',
            'actif' => 'boolean',
        ]);

        $validatedData['actif'] = $request->has('actif');

        Entrepot::create($validatedData);

        return redirect()->route('admin.entrepots.index')
            ->with('success', 'Entrepôt créé avec succès.');
    }

    public function show(Entrepot $entrepot)
    {
        $entrepot->load(['stocks.produit', 'franchises.user']);
        
        // Stocks avec alerte
        $stocksAlertes = $entrepot->stocks()
            ->with('produit')
            ->whereRaw('quantite_disponible <= seuil_alerte')
            ->get();

        // Statistiques de l'entrepôt
        $stats = [
            'total_produits' => $entrepot->stocks()->distinct('produit_id')->count(),
            'stock_total' => $entrepot->stocks()->sum('quantite_disponible'),
            'alertes' => $stocksAlertes->count(),
            'franchises' => $entrepot->franchises()->count(),
        ];

        return view('admin.entrepots.show', compact('entrepot', 'stocksAlertes', 'stats'));
    }

    public function edit(Entrepot $entrepot)
    {
        return view('admin.entrepots.edit', compact('entrepot'));
    }

    public function update(Request $request, Entrepot $entrepot)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'ville' => 'required|string|max:100',
            'code_postal' => 'required|string|max:10',
            'telephone' => 'nullable|string|max:20',
            'actif' => 'boolean',
        ]);

        $validatedData['actif'] = $request->has('actif');

        $entrepot->update($validatedData);

        return redirect()->route('admin.entrepots.index')
            ->with('success', 'Entrepôt mis à jour avec succès.');
    }

    public function destroy(Entrepot $entrepot)
    {
        // Vérifier s'il y a des stocks
        if ($entrepot->stocks()->count() > 0) {
            return redirect()->route('admin.entrepots.index')
                ->with('error', 'Impossible de supprimer cet entrepôt car il contient des stocks.');
        }

        // Vérifier s'il y a des franchises
        if ($entrepot->franchises()->count() > 0) {
            return redirect()->route('admin.entrepots.index')
                ->with('error', 'Impossible de supprimer cet entrepôt car il est assigné à des franchises.');
        }

        $entrepot->delete();

        return redirect()->route('admin.entrepots.index')
            ->with('success', 'Entrepôt supprimé avec succès.');
    }

    public function stocks(Entrepot $entrepot)
    {
        $stocks = $entrepot->stocks()->with('produit')->paginate(20);
        $produits = Produit::whereNotIn('id', $entrepot->stocks()->pluck('produit_id'))->get();

        return view('admin.entrepots.stocks', compact('entrepot', 'stocks', 'produits'));
    }

    public function addStock(Request $request, Entrepot $entrepot)
    {
        $validatedData = $request->validate([
            'produit_id' => 'required|exists:produits,id',
            'quantite_disponible' => 'required|integer|min:0',
            'seuil_alerte' => 'required|integer|min:0',
        ]);

        // Vérifier si le stock n'existe pas déjà
        $existingStock = Stock::where('entrepot_id', $entrepot->id)
            ->where('produit_id', $validatedData['produit_id'])
            ->first();

        if ($existingStock) {
            return redirect()->back()
                ->with('error', 'Ce produit est déjà en stock dans cet entrepôt.');
        }

        Stock::create([
            'entrepot_id' => $entrepot->id,
            'produit_id' => $validatedData['produit_id'],
            'quantite_disponible' => $validatedData['quantite_disponible'],
            'seuil_alerte' => $validatedData['seuil_alerte'],
        ]);

        return redirect()->back()
            ->with('success', 'Stock ajouté avec succès.');
    }

    public function updateStock(Request $request, Entrepot $entrepot, Stock $stock)
    {
        if ($request->input('action') === 'restock') {
            // Mode réapprovisionnement
            $validatedData = $request->validate([
                'quantite_ajout' => 'required|integer|min:1',
                'quantite_disponible' => 'required|integer|min:0',
                'seuil_alerte' => 'required|integer|min:0',
            ]);

            // La quantité finale a déjà été calculée par JavaScript
            $stock->update([
                'quantite_disponible' => $validatedData['quantite_disponible'],
                'seuil_alerte' => $validatedData['seuil_alerte'],
            ]);

            return redirect()->back()
                ->with('success', 'Stock réapprovisionné avec succès. Ajout de ' . $validatedData['quantite_ajout'] . ' unités.');
        } else {
            // Mode édition normale
            $validatedData = $request->validate([
                'quantite_disponible' => 'required|integer|min:0',
                'seuil_alerte' => 'required|integer|min:0',
            ]);

            $stock->update($validatedData);

            return redirect()->back()
                ->with('success', 'Stock mis à jour avec succès.');
        }
    }
}
