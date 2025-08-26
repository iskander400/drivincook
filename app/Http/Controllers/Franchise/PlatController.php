<?php

namespace App\Http\Controllers\Franchise;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Plat;
use App\Models\Produit;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PlatController extends Controller
{
    use AuthorizesRequests;
    public function index(Menu $menu)
    {
        $this->authorize('view', $menu);
        
        $plats = $menu->plats()->orderBy('ordre')->get();
        
        return view('franchise.plats.index', compact('menu', 'plats'));
    }

    public function create(Menu $menu)
    {
        $this->authorize('view', $menu);
        
        $franchise = auth()->user()->franchise;
        
        // Récupérer tous les produits avec leur stock pour cette franchise
        $produits = Produit::with(['stocks' => function($query) use ($franchise) {
            $query->where('entrepot_id', $franchise->entrepot_id);
        }])->where('actif', true)->get();
        
        return view('franchise.plats.create', compact('menu', 'produits'));
    }

    public function store(Request $request, Menu $menu)
    {
        $this->authorize('update', $menu);

        $validated = $request->validate([
            'nom_fr' => 'required|string|max:255',
            'nom_en' => 'nullable|string|max:255',
            'nom_es' => 'nullable|string|max:255',
            'description_fr' => 'nullable|string',
            'description_en' => 'nullable|string',
            'description_es' => 'nullable|string',
            'ingredients_fr' => 'nullable|string',
            'ingredients_en' => 'nullable|string',
            'ingredients_es' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'type_plat' => 'nullable|in:entree,plat,dessert,boisson',
            'image_url' => 'nullable|string|max:255',
            'temps_preparation' => 'nullable|integer|min:0',
            'allergenes' => 'nullable|string',
            'vegetarien' => 'boolean',
            'vegan' => 'boolean',
            'sans_gluten' => 'boolean',
            'disponible' => 'boolean',
            'populaire' => 'boolean',
            'calories' => 'nullable|integer|min:0',
            'ordre' => 'required|integer|min:0',
            'produits' => 'nullable|array',
            'produits.*' => 'exists:produits,id',
            'quantites' => 'nullable|array',
            'quantites.*' => 'numeric|min:0.001',
        ]);

        $validated['menu_id'] = $menu->id;

        // Vérifier que les produits sélectionnés sont disponibles en stock
        $franchise = auth()->user()->franchise;
        if (isset($validated['produits']) && is_array($validated['produits'])) {
            foreach ($validated['produits'] as $index => $produitId) {
                $quantiteRequise = $validated['quantites'][$index] ?? 1;
                
                $stock = Stock::where('entrepot_id', $franchise->entrepot_id)
                             ->where('produit_id', $produitId)
                             ->first();
                
                if (!$stock || $stock->quantite_disponible < $quantiteRequise) {
                    $produit = Produit::find($produitId);
                    return back()->withErrors(['produits' => "Stock insuffisant pour le produit: {$produit->nom}"])
                                ->withInput();
                }
            }
        }

        $plat = Plat::create($validated);

        // Associer les produits au plat avec leur quantité requise
        if (isset($validated['produits']) && is_array($validated['produits'])) {
            $produitsData = [];
            foreach ($validated['produits'] as $index => $produitId) {
                $quantiteRequise = $validated['quantites'][$index] ?? 1;
                $produitsData[$produitId] = ['quantite_requise' => $quantiteRequise];
            }
            $plat->produits()->sync($produitsData);
        }

        return redirect()->route('franchise.menus.plats.index', $menu)
                         ->with('success', 'Plat créé avec succès.');
    }

    public function show(Menu $menu, Plat $plat)
    {
        $this->authorize('view', $menu);
        
        return view('franchise.plats.show', compact('menu', 'plat'));
    }

    public function edit(Menu $menu, Plat $plat)
    {
        $this->authorize('update', $menu);
        
        return view('franchise.plats.edit', compact('menu', 'plat'));
    }

    public function update(Request $request, Menu $menu, Plat $plat)
    {
        $this->authorize('update', $menu);

        $validated = $request->validate([
            'nom_fr' => 'required|string|max:255',
            'nom_en' => 'nullable|string|max:255',
            'nom_es' => 'nullable|string|max:255',
            'description_fr' => 'nullable|string',
            'description_en' => 'nullable|string',
            'description_es' => 'nullable|string',
            'ingredients_fr' => 'nullable|string',
            'ingredients_en' => 'nullable|string',
            'ingredients_es' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'type_plat' => 'nullable|in:entree,plat,dessert,boisson',
            'image_url' => 'nullable|string|max:255',
            'temps_preparation' => 'nullable|integer|min:0',
            'allergenes' => 'nullable|string',
            'vegetarien' => 'boolean',
            'vegan' => 'boolean',
            'sans_gluten' => 'boolean',
            'disponible' => 'boolean',
            'populaire' => 'boolean',
            'calories' => 'nullable|integer|min:0',
            'ordre' => 'required|integer|min:0',
        ]);

        $plat->update($validated);

        return redirect()->route('franchise.menus.plats.index', $menu)
                         ->with('success', 'Plat mis à jour avec succès.');
    }

    public function destroy(Menu $menu, Plat $plat)
    {
        $this->authorize('update', $menu);
        
        $plat->delete();

        return redirect()->route('franchise.menus.plats.index', $menu)
                         ->with('success', 'Plat supprimé avec succès.');
    }

    public function toggleDisponibilite(Menu $menu, Plat $plat)
    {
        $this->authorize('update', $menu);
        
        $plat->update(['disponible' => !$plat->disponible]);

        return back()->with('success', 'Disponibilité du plat mise à jour avec succès.');
    }

    public function togglePopulaire(Menu $menu, Plat $plat)
    {
        $this->authorize('update', $menu);
        
        $plat->update(['populaire' => !$plat->populaire]);

        return back()->with('success', 'Statut populaire du plat mis à jour avec succès.');
    }
}