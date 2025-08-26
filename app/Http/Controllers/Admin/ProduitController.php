<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProduitController extends Controller
{
    public function index(Request $request)
    {
        $query = Produit::with(['stocks.entrepot']);

        // Filtres
        if ($request->filled('categorie')) {
            $query->where('categorie', $request->categorie);
        }

        if ($request->filled('type')) {
            if ($request->type == 'fini') {
                $query->whereIn('categorie', ['entree', 'plat', 'dessert', 'boisson']);
            } else {
                $query->where('categorie', 'ingredient');
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'LIKE', "%{$search}%")
                  ->orWhere('reference', 'LIKE', "%{$search}%");
            });
        }

        $produits = $query->orderBy('created_at', 'desc')->get();

        // Statistiques
        $stats = [
            'total' => Produit::count(),
            'actifs' => Produit::where('actif', true)->count(),
            'stock_faible' => Stock::whereRaw('quantite_disponible <= seuil_alerte')->count(),
            'categories' => Produit::distinct('categorie')->count(),
        ];

        // Alertes de stock (seulement si il y a des données de stock)
        $alertes_stock = collect(); // Collection vide pour l'instant
        if (Stock::count() > 0) {
            $alertes_stock = Stock::with(['produit', 'entrepot'])
                ->whereRaw('quantite_disponible <= seuil_alerte')
                ->get();
        }

        return view('admin.produits.index', compact('produits', 'stats', 'alertes_stock'));
    }

    public function create()
    {
        return view('admin.produits.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'reference' => 'required|string|max:50|unique:produits',
            'description' => 'nullable|string',
            'categorie' => 'required|in:entree,plat,dessert,boisson,ingredient',
            'prix_unitaire' => 'required|numeric|min:0',
            'unite_mesure' => 'required|string|max:20',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'actif' => 'boolean',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $validatedData['image'] = $request->file('image')->store('produits', 'public');
        }

        $validatedData['actif'] = $request->has('actif');

        Produit::create($validatedData);

        return redirect()->route('admin.produits.index')
            ->with('success', 'Produit ajouté avec succès.');
    }

    public function show(Produit $produit)
    {
        $produit->load(['stocks.entrepot']);
        return view('admin.produits.show', compact('produit'));
    }

    public function edit(Produit $produit)
    {
        return view('admin.produits.edit', compact('produit'));
    }

    public function update(Request $request, Produit $produit)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'reference' => 'required|string|max:50|unique:produits,reference,' . $produit->id,
            'description' => 'nullable|string',
            'categorie' => 'required|in:entree,plat,dessert,boisson,ingredient',
            'prix_unitaire' => 'required|numeric|min:0',
            'unite_mesure' => 'required|string|max:20',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'actif' => 'boolean',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($produit->image) {
                Storage::disk('public')->delete($produit->image);
            }
            $validatedData['image'] = $request->file('image')->store('produits', 'public');
        }

        $validatedData['actif'] = $request->has('actif');

        $produit->update($validatedData);

        return redirect()->route('admin.produits.index')
            ->with('success', 'Produit mis à jour avec succès.');
    }

    public function destroy(Produit $produit)
    {
        // Delete image if exists
        if ($produit->image) {
            Storage::disk('public')->delete($produit->image);
        }

        $produit->delete();

        return redirect()->route('admin.produits.index')
            ->with('success', 'Produit supprimé avec succès.');
    }
}
