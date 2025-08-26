<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Camion;
use App\Models\Franchise;
use App\Models\MaintenanceCamion;
use Illuminate\Http\Request;

class CamionController extends Controller
{
    public function index(Request $request)
    {
        $query = Camion::with(['franchise.user']);

        // Filtres
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('franchise_id')) {
            $query->where('franchise_id', $request->franchise_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('immatriculation', 'LIKE', "%{$search}%")
                  ->orWhere('marque', 'LIKE', "%{$search}%")
                  ->orWhere('modele', 'LIKE', "%{$search}%");
            });
        }

        $camions = $query->orderBy('created_at', 'desc')->get();
        $franchises = Franchise::with('user')->where('status', 'approved')->get();

        // Statistiques
        $stats = [
            'total' => Camion::count(),
            'disponibles' => Camion::where('statut', 'disponible')->count(),
            'maintenance' => Camion::where('statut', 'maintenance')->count(),
            'mission' => Camion::where('statut', 'en_mission')->count(),
        ];

        return view('admin.camions.index', compact('camions', 'franchises', 'stats'));
    }

    public function create()
    {
        $franchises = Franchise::with('user')->where('status', 'approved')->get();
        return view('admin.camions.create', compact('franchises'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'immatriculation' => 'required|string|max:20|unique:camions',
            'marque' => 'required|string|max:100',
            'modele' => 'required|string|max:100',
            'annee' => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'couleur' => 'nullable|string|max:50',
            'numero_chassis' => 'nullable|string|max:50|unique:camions',
            'kilometrage' => 'nullable|integer|min:0',
            'capacite_volume' => 'required|numeric|min:0',
            'capacite_poids' => 'required|integer|min:0',
            'franchise_id' => 'nullable|exists:franchises,id',
            'statut' => 'required|in:disponible,en_mission,maintenance,hors_service',
            'emplacement_actuel' => 'nullable|string|max:255',
            'date_derniere_revision' => 'nullable|date',
            'date_prochaine_revision' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        Camion::create($validatedData);

        return redirect()->route('admin.camions.index')
            ->with('success', 'Camion ajouté avec succès.');
    }

    public function show(Camion $camion)
    {
        $camion->load(['franchise.user', 'maintenances']);
        $historique_maintenances = $camion->maintenances()->orderBy('date_maintenance', 'desc')->get();
        
        return view('admin.camions.show', compact('camion', 'historique_maintenances'));
    }

    public function edit(Camion $camion)
    {
        $franchises = Franchise::with('user')->where('status', 'approved')->get();
        return view('admin.camions.edit', compact('camion', 'franchises'));
    }

    public function update(Request $request, Camion $camion)
    {
        $validatedData = $request->validate([
            'immatriculation' => 'required|string|max:20|unique:camions,immatriculation,' . $camion->id,
            'marque' => 'required|string|max:100',
            'modele' => 'required|string|max:100',
            'annee' => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'couleur' => 'nullable|string|max:50',
            'numero_chassis' => 'nullable|string|max:50|unique:camions,numero_chassis,' . $camion->id,
            'kilometrage' => 'nullable|integer|min:0',
            'capacite_volume' => 'required|numeric|min:0',
            'capacite_poids' => 'required|integer|min:0',
            'franchise_id' => 'nullable|exists:franchises,id',
            'statut' => 'required|in:disponible,en_mission,maintenance,hors_service',
            'emplacement_actuel' => 'nullable|string|max:255',
            'date_derniere_revision' => 'nullable|date',
            'date_prochaine_revision' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        // Si une franchise est assignée et que le camion n'était pas déjà assigné à cette franchise
        if (isset($validatedData['franchise_id']) && 
            $validatedData['franchise_id'] !== $camion->franchise_id && 
            $validatedData['franchise_id'] !== null) {
            // Automatiquement mettre le statut à "en_mission" lors de l'assignation
            $validatedData['statut'] = 'en_mission';
        }

        // Si la franchise est retirée (camion désassigné), remettre à disponible
        if (isset($validatedData['franchise_id']) && 
            $validatedData['franchise_id'] === null && 
            $camion->franchise_id !== null) {
            $validatedData['statut'] = 'disponible';
        }

        $camion->update($validatedData);

        return redirect()->route('admin.camions.index')
            ->with('success', 'Camion mis à jour avec succès.');
    }

    public function destroy(Camion $camion)
    {
        $camion->delete();

        return redirect()->route('admin.camions.index')
            ->with('success', 'Camion supprimé avec succès.');
    }

    public function maintenance(Request $request, Camion $camion)
    {
        $validatedData = $request->validate([
            'type_maintenance' => 'required|in:revision,reparation,entretien',
            'date_maintenance' => 'required|date|after:yesterday',
            'description' => 'nullable|string',
        ], [
            'date_maintenance.after' => 'La date de maintenance ne peut pas être dans le passé.',
        ]);

        // Créer l'entrée de maintenance
        MaintenanceCamion::create([
            'camion_id' => $camion->id,
            'type' => $validatedData['type_maintenance'],
            'date_intervention' => $validatedData['date_maintenance'],
            'description' => $validatedData['description'] ?: 'Maintenance programmée',
            'kilometrage_intervention' => $camion->kilometrage ?? 0,
            'statut' => 'planifiee',
        ]);

        // Mettre à jour seulement la date de prochaine révision
        // Le statut du camion reste inchangé quand la maintenance est planifiée
        $camion->update([
            'date_prochaine_revision' => $validatedData['date_maintenance'],
        ]);

        return redirect()->route('admin.camions.index')
            ->with('success', 'Maintenance programmée avec succès.');
    }

    public function assignerFranchise(Request $request, Camion $camion)
    {
        $request->validate([
            'franchise_id' => 'required|exists:franchises,id',
            'emplacement' => 'required|string|max:255',
        ]);

        $camion->update([
            'franchise_id' => $request->franchise_id,
            'emplacement_actuel' => $request->emplacement,
            'statut' => 'en_mission',
        ]);

        return redirect()->route('admin.camions.show', $camion)
            ->with('success', 'Camion assigné à la franchise avec succès.');
    }
}