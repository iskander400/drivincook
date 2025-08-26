<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Franchise;
use App\Models\User;
use App\Models\Entrepot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class FranchiseController extends Controller
{
    public function index()
    {
        $franchises = Franchise::with(['user', 'entrepot', 'camions'])->paginate(10);
        return view('admin.franchises.index', compact('franchises'));
    }

    public function create()
    {
        $entrepots = Entrepot::where('actif', true)->get();
        return view('admin.franchises.create', compact('entrepots'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'nom_entreprise' => 'required|string|max:255',
            'entrepot_id' => 'required|exists:entrepots,id',
            'date_signature' => 'required|date',
            'droit_entree' => 'nullable|numeric|min:0',
            'pourcentage_ca' => 'nullable|numeric|min:0|max:100',
            'notes' => 'nullable|string',
        ]);

        // Créer l'utilisateur
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'type' => 'franchise',
        ]);

        // Générer le numéro de franchise
        $lastFranchise = Franchise::orderBy('id', 'desc')->first();
        $nextNumber = $lastFranchise ? (int)substr($lastFranchise->numero_franchise, 2) + 1 : 1;
        $numeroFranchise = 'FR' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        // Créer la franchise
        Franchise::create([
            'user_id' => $user->id,
            'entrepot_id' => $request->entrepot_id,
            'nom_entreprise' => $request->nom_entreprise,
            'numero_franchise' => $numeroFranchise,
            'date_signature' => $request->date_signature,
            'droit_entree' => $request->droit_entree ?? 50000.00,
            'pourcentage_ca' => $request->pourcentage_ca ?? 4.00,
            'notes' => $request->notes,
        ]);

        return redirect()->route('admin.franchises.index')
            ->with('success', 'Franchise créée avec succès.');
    }

    public function show(Franchise $franchise)
    {
        $franchise->load(['user', 'entrepot', 'camions', 'ventes', 'commandes']);
        return view('admin.franchises.show', compact('franchise'));
    }

    public function edit(Franchise $franchise)
    {
        $entrepots = Entrepot::where('actif', true)->get();
        return view('admin.franchises.edit', compact('franchise', 'entrepots'));
    }

    public function update(Request $request, Franchise $franchise)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $franchise->user_id,
            'nom_entreprise' => 'required|string|max:255',
            'entrepot_id' => 'required|exists:entrepots,id',
            'date_signature' => 'required|date',
            'droit_entree' => 'nullable|numeric|min:0',
            'pourcentage_ca' => 'nullable|numeric|min:0|max:100',
            'actif' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        // Mettre à jour l'utilisateur
        $franchise->user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // Mettre à jour la franchise
        $franchise->update([
            'entrepot_id' => $request->entrepot_id,
            'nom_entreprise' => $request->nom_entreprise,
            'date_signature' => $request->date_signature,
            'droit_entree' => $request->droit_entree ?? 50000.00,
            'pourcentage_ca' => $request->pourcentage_ca ?? 4.00,
            'actif' => $request->boolean('actif'),
            'notes' => $request->notes,
        ]);

        return redirect()->route('admin.franchises.index')
            ->with('success', 'Franchise mise à jour avec succès.');
    }

    public function destroy(Franchise $franchise)
    {
        // Supprimer l'utilisateur (qui supprimera aussi la franchise par cascade)
        $franchise->user->delete();

        return redirect()->route('admin.franchises.index')
            ->with('success', 'Franchise supprimée avec succès.');
    }

    public function pending()
    {
        $franchises = Franchise::with(['user', 'entrepot'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.franchises.pending', compact('franchises'));
    }

    public function approve(Request $request, Franchise $franchise)
    {
        // Validation
        $request->validate([
            'notes_approbation' => 'nullable|string|max:1000',
        ]);

        // Approuver la franchise
        $franchise->approve(auth()->id());
        
        // Mettre à jour les notes si fournies
        if ($request->notes_approbation) {
            $franchise->update([
                'notes' => $franchise->notes . ' - Approbation: ' . $request->notes_approbation
            ]);
        }

        return redirect()->route('admin.franchises.pending')
            ->with('success', 'Franchise ' . $franchise->numero_franchise . ' approuvée avec succès !');
    }

    public function reject(Request $request, Franchise $franchise)
    {
        // Validation
        $request->validate([
            'raison_rejet' => 'required|string|max:255',
            'commentaire_rejet' => 'nullable|string|max:1000',
        ]);

        // Rejeter la franchise avec la raison
        $reason = $request->raison_rejet;
        if ($request->commentaire_rejet) {
            $reason .= ' - ' . $request->commentaire_rejet;
        }
        
        $franchise->reject(auth()->id(), $reason);

        return redirect()->route('admin.franchises.pending')
            ->with('success', 'Demande de franchise ' . $franchise->numero_franchise . ' rejetée avec succès.');
    }
}