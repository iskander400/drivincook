<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceCamion;
use App\Models\Camion;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index()
    {
        $maintenances = MaintenanceCamion::with(['camion'])
                                        ->orderBy('date_intervention', 'desc')
                                        ->paginate(20);

        $stats = [
            'total' => MaintenanceCamion::count(),
            'planifiees' => MaintenanceCamion::where('statut', 'planifiee')->count(),
            'en_cours' => MaintenanceCamion::where('statut', 'en_cours')->count(),
            'terminees' => MaintenanceCamion::where('statut', 'terminee')->count(),
            'en_retard' => MaintenanceCamion::where('statut', 'planifiee')
                                          ->where('date_intervention', '<', now()->toDateString())
                                          ->count(),
        ];

        return view('admin.maintenances.index', compact('maintenances', 'stats'));
    }

    public function show(MaintenanceCamion $maintenance)
    {
        $maintenance->load(['camion']);
        return view('admin.maintenances.show', compact('maintenance'));
    }

    public function updateStatut(Request $request, MaintenanceCamion $maintenance)
    {
        $request->validate([
            'statut' => 'required|in:planifiee,en_cours,terminee',
            'cout' => 'nullable|numeric|min:0',
            'garage' => 'nullable|string',
            'description' => 'nullable|string',
            'date_prochaine_maintenance' => 'nullable|date|after:today',
        ]);
        
        // Si le statut est terminee, la date de prochaine maintenance est obligatoire
        if ($request->statut === 'terminee' && !$request->date_prochaine_maintenance) {
            return redirect()->back()
                           ->with('error', 'La date de la prochaine maintenance est obligatoire lorsque la maintenance est terminée.');
        }

        // Vérifier que le nouveau statut est valide selon la progression
        $currentStatut = $maintenance->statut;
        $newStatut = $request->statut;
        
        // Définir la progression autorisée
        $validTransitions = [
            'planifiee' => ['en_cours', 'terminee'],
            'en_cours' => ['terminee'],
            'terminee' => [] // Aucune transition possible depuis terminee
        ];
        
        // Vérifier si la transition est autorisée
        if (!in_array($newStatut, $validTransitions[$currentStatut] ?? [])) {
            return redirect()->back()
                           ->with('error', 'Transition de statut non autorisée. Vous ne pouvez pas revenir à un statut précédent.');
        }

        $data = [
            'statut' => $request->statut,
            'cout' => $request->cout,
            'garage' => $request->garage,
            'description' => $request->description ?: $maintenance->description,
        ];

        $maintenance->update($data);

        // Mettre à jour le statut du camion selon le statut de la maintenance
        if ($request->statut === 'planifiee') {
            // Quand c'est planifié, le statut du camion reste inchangé
            // Pas de modification du statut du camion
        } elseif ($request->statut === 'en_cours') {
            // Quand la maintenance commence, mettre le camion en maintenance
            $maintenance->camion->update(['statut' => 'maintenance']);
        } elseif ($request->statut === 'terminee') {
            // Si terminée, remettre le camion dans son état normal et programmer la prochaine maintenance
            $camionUpdates = [];
            
            // Déterminer le statut normal du camion
            if ($maintenance->camion->franchise_id) {
                $camionUpdates['statut'] = 'en_mission';
            } else {
                $camionUpdates['statut'] = 'disponible';
            }
            
            // Mettre à jour la date de dernière révision à aujourd'hui
            $camionUpdates['date_derniere_revision'] = now()->toDateString();
            
            // Programmer la prochaine maintenance si une date a été fournie
            if ($request->date_prochaine_maintenance) {
                $camionUpdates['date_prochaine_revision'] = $request->date_prochaine_maintenance;
            }
            
            $maintenance->camion->update($camionUpdates);
        }

        return redirect()->route('admin.maintenances.show', $maintenance)
                        ->with('success', 'Maintenance mise à jour avec succès.');
    }

    public function carnetEntretien(Camion $camion)
    {
        $camion->load(['maintenances' => function($query) {
            $query->orderBy('date_intervention', 'desc');
        }]);

        return view('admin.maintenances.carnet', compact('camion'));
    }

    public function destroy(MaintenanceCamion $maintenance)
    {
        // Vérifier si la maintenance peut être supprimée
        if ($maintenance->statut === 'terminee') {
            return redirect()->back()
                           ->with('error', 'Une maintenance terminée ne peut pas être supprimée.');
        }

        // Remettre le camion en état normal selon le statut de la maintenance supprimée
        if ($maintenance->statut === 'en_cours') {
            // Si la maintenance était en cours, remettre le camion dans son état normal
            if ($maintenance->camion->franchise_id) {
                $maintenance->camion->update(['statut' => 'en_mission']);
            } else {
                $maintenance->camion->update(['statut' => 'disponible']);
            }
        }
        // Si la maintenance était planifiée, ne pas changer le statut du camion
        // car il n'avait jamais été modifié

        $maintenance->delete();

        return redirect()->route('admin.maintenances.index')
                        ->with('success', 'Maintenance supprimée avec succès.');
    }
}