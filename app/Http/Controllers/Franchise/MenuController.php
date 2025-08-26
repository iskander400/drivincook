<?php

namespace App\Http\Controllers\Franchise;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Plat;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class MenuController extends Controller
{
    use AuthorizesRequests;
    public function index()
    {
        $menus = Menu::where('franchise_id', auth()->user()->franchise->id)
                    ->with('plats')
                    ->ordonne()
                    ->get();
        
        return view('franchise.menus.index', compact('menus'));
    }

    public function create()
    {
        return view('franchise.menus.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_fr' => 'required|string|max:255',
            'nom_en' => 'nullable|string|max:255',
            'nom_es' => 'nullable|string|max:255',
            'description_fr' => 'nullable|string',
            'description_en' => 'nullable|string',
            'description_es' => 'nullable|string',
            'image_url' => 'nullable|string|max:255',
            'ordre' => 'required|integer|min:0',
            'actif' => 'boolean',
        ]);

        $validated['franchise_id'] = auth()->user()->franchise->id;

        Menu::create($validated);

        return redirect()->route('franchise.menus.index')->with('success', 'Menu créé avec succès.');
    }

    public function show(Menu $menu)
    {
        $this->authorize('view', $menu);
        
        $menu->load('plats');
        
        return view('franchise.menus.show', compact('menu'));
    }

    public function edit(Menu $menu)
    {
        $this->authorize('update', $menu);
        
        return view('franchise.menus.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $this->authorize('update', $menu);

        $validated = $request->validate([
            'nom_fr' => 'required|string|max:255',
            'nom_en' => 'nullable|string|max:255',
            'nom_es' => 'nullable|string|max:255',
            'description_fr' => 'nullable|string',
            'description_en' => 'nullable|string',
            'description_es' => 'nullable|string',
            'image_url' => 'nullable|string|max:255',
            'ordre' => 'required|integer|min:0',
            'actif' => 'boolean',
        ]);

        $menu->update($validated);

        return redirect()->route('franchise.menus.index')->with('success', 'Menu mis à jour avec succès.');
    }

    public function destroy(Menu $menu)
    {
        $this->authorize('delete', $menu);
        
        $menu->delete();

        return redirect()->route('franchise.menus.index')->with('success', 'Menu supprimé avec succès.');
    }

    public function toggleStatus(Menu $menu)
    {
        $this->authorize('update', $menu);
        
        $menu->update(['actif' => !$menu->actif]);

        return back()->with('success', 'Statut du menu mis à jour avec succès.');
    }
}