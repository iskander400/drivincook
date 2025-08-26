<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Plat;
use App\Models\Camion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PanierController extends Controller
{
    public function add(Request $request)
    {
        $validated = $request->validate([
            'plat_id' => 'required|exists:plats,id',
            'camion_id' => 'required|exists:camions,id',
            'quantite' => 'required|integer|min:1|max:10',
            'notes_speciales' => 'nullable|string|max:255'
        ]);

        $plat = Plat::findOrFail($validated['plat_id']);
        $camion = Camion::findOrFail($validated['camion_id']);

        // Vérifier que le plat appartient à la franchise du camion
        $platExists = Plat::whereHas('menu', function($query) use ($camion) {
                           $query->where('franchise_id', $camion->franchise_id);
                       })
                       ->where('id', $plat->id)
                       ->where('disponible', true)
                       ->exists();

        if (!$platExists) {
            return response()->json(['error' => 'Ce plat n\'est pas disponible sur ce camion.'], 400);
        }

        // Récupérer le panier de la session
        $panier = Session::get('panier', []);
        
        // Vérifier si le panier contient déjà des plats d'un autre camion
        if (!empty($panier) && isset($panier['camion_id']) && $panier['camion_id'] != $camion->id) {
            return response()->json([
                'error' => 'Vous ne pouvez commander que sur un camion à la fois. Videz votre panier pour changer de camion.',
                'change_camion' => true
            ], 400);
        }

        // Initialiser le panier si vide
        if (empty($panier)) {
            $panier = [
                'camion_id' => $camion->id,
                'camion_nom' => $camion->franchise->nom_entreprise ?? 'Camion',
                'items' => [],
                'total' => 0
            ];
        }

        // Ajouter ou mettre à jour l'item
        $itemKey = $plat->id . '_' . md5($validated['notes_speciales'] ?? '');
        
        if (isset($panier['items'][$itemKey])) {
            $panier['items'][$itemKey]['quantite'] += $validated['quantite'];
        } else {
            $panier['items'][$itemKey] = [
                'plat_id' => $plat->id,
                'nom' => $plat->getNom(),
                'prix' => $plat->prix,
                'quantite' => $validated['quantite'],
                'notes_speciales' => $validated['notes_speciales'] ?? '',
                'image_url' => $plat->image_url
            ];
        }

        // Recalculer le total
        $panier['total'] = collect($panier['items'])->sum(function($item) {
            return $item['prix'] * $item['quantite'];
        });

        Session::put('panier', $panier);

        return response()->json([
            'success' => true,
            'message' => 'Plat ajouté au panier',
            'panier' => $panier,
            'panier_count' => collect($panier['items'])->sum('quantite')
        ]);
    }

    public function show()
    {
        $panier = Session::get('panier', []);
        
        if (empty($panier)) {
            return view('client.panier.empty');
        }

        $camion = Camion::with('franchise')->find($panier['camion_id']);
        
        return view('client.panier.show', compact('panier', 'camion'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'index' => 'sometimes|integer',
            'item_key' => 'sometimes|string',
            'quantite' => 'required|integer|min:0|max:10'
        ]);

        $panier = Session::get('panier', []);
        
        // Support for both structures
        if (isset($validated['index'])) {
            // CommandeController structure (array indexed)
            if (empty($panier) || !isset($panier[$validated['index']])) {
                return response()->json(['error' => 'Item non trouvé dans le panier'], 404);
            }

            if ($validated['quantite'] == 0) {
                unset($panier[$validated['index']]);
                $panier = array_values($panier); // Reindex array
            } else {
                $panier[$validated['index']]['quantite'] = $validated['quantite'];
            }

            Session::put('panier', $panier);
            return response()->json(['success' => true]);
        } else {
            // PanierController structure (associative array)
            if (empty($panier) || !isset($panier['items'][$validated['item_key']])) {
                return response()->json(['error' => 'Item non trouvé dans le panier'], 404);
            }

            if ($validated['quantite'] == 0) {
                unset($panier['items'][$validated['item_key']]);
            } else {
                $panier['items'][$validated['item_key']]['quantite'] = $validated['quantite'];
            }

            // Recalculer le total
            $panier['total'] = collect($panier['items'])->sum(function($item) {
                return $item['prix'] * $item['quantite'];
            });

            // Si le panier est vide, le supprimer
            if (empty($panier['items'])) {
                Session::forget('panier');
                return response()->json(['success' => true, 'panier_vide' => true]);
            }

            Session::put('panier', $panier);

            return response()->json([
                'success' => true,
                'panier' => $panier,
                'panier_count' => collect($panier['items'])->sum('quantite')
            ]);
        }
    }

    public function remove(Request $request)
    {
        $validated = $request->validate([
            'index' => 'sometimes|integer',
            'item_key' => 'sometimes|string',
            'plat_id' => 'sometimes|integer'
        ]);

        $panier = Session::get('panier', []);
        
        // Support for different structures
        if (isset($validated['index'])) {
            // CommandeController structure (array indexed)
            if (empty($panier) || !isset($panier[$validated['index']])) {
                return response()->json(['error' => 'Item non trouvé dans le panier'], 404);
            }

            unset($panier[$validated['index']]);
            $panier = array_values($panier); // Reindex array
            Session::put('panier', $panier);
            return response()->json(['success' => true]);
        } elseif (isset($validated['plat_id'])) {
            // Find and remove by plat_id (for step 2 sidebar)
            $found = false;
            foreach ($panier as $index => $item) {
                if ($item['plat_id'] == $validated['plat_id']) {
                    unset($panier[$index]);
                    $panier = array_values($panier);
                    $found = true;
                    break;
                }
            }
            
            if (!$found) {
                return response()->json(['error' => 'Item non trouvé dans le panier'], 404);
            }
            
            Session::put('panier', $panier);
            return response()->json(['success' => true]);
        } else {
            // PanierController structure (associative array)
            if (empty($panier) || !isset($panier['items'][$validated['item_key']])) {
                return response()->json(['error' => 'Item non trouvé dans le panier'], 404);
            }

            unset($panier['items'][$validated['item_key']]);

            // Recalculer le total
            $panier['total'] = collect($panier['items'])->sum(function($item) {
                return $item['prix'] * $item['quantite'];
            });

            // Si le panier est vide, le supprimer
            if (empty($panier['items'])) {
                Session::forget('panier');
                return response()->json(['success' => true, 'panier_vide' => true]);
            }

            Session::put('panier', $panier);

            return response()->json([
                'success' => true,
                'panier' => $panier,
                'panier_count' => collect($panier['items'])->sum('quantite')
            ]);
        }
    }

    public function clear()
    {
        Session::forget('panier');
        
        return response()->json(['success' => true, 'message' => 'Panier vidé']);
    }

    public function count()
    {
        $panier = Session::get('panier', []);
        
        if (empty($panier)) {
            $count = 0;
            $items = [];
            $total = 0;
        } elseif (isset($panier['items'])) {
            // PanierController structure
            $count = collect($panier['items'])->sum('quantite');
            $items = collect($panier['items'])->values()->toArray();
            $total = $panier['total'] ?? 0;
        } else {
            // CommandeController structure (simple array)
            $count = collect($panier)->sum('quantite');
            $items = collect($panier)->map(function($item) {
                return [
                    'plat_id' => $item['plat_id'],
                    'nom' => $item['nom'],
                    'quantite' => $item['quantite'],
                    'prix' => $item['prix'],
                    'notes' => $item['notes'] ?? ''
                ];
            })->toArray();
            $total = collect($panier)->sum(function($item) {
                return $item['prix'] * $item['quantite'];
            });
        }
        
        return response()->json([
            'count' => $count,
            'items' => $items,
            'total' => $total
        ]);
    }
}