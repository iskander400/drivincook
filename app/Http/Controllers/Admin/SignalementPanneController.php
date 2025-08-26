<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SignalementPanne;
use Illuminate\Http\Request;

class SignalementPanneController extends Controller
{
    public function index()
    {
        $signalements = SignalementPanne::with(['camion', 'franchise'])
                                       ->orderBy('created_at', 'desc')
                                       ->paginate(20);

        $stats = [
            'total' => SignalementPanne::count(),
            'en_attente' => SignalementPanne::where('statut', 'en_attente')->count(),
            'en_cours' => SignalementPanne::where('statut', 'en_cours')->count(),
            'resolu' => SignalementPanne::where('statut', 'resolu')->count(),
            'urgents' => SignalementPanne::whereIn('urgence', ['haute', 'critique'])
                                        ->where('statut', '!=', 'resolu')
                                        ->count(),
        ];

        return view('admin.signalements.index', compact('signalements', 'stats'));
    }

    public function show(SignalementPanne $signalement)
    {
        $signalement->load(['camion', 'franchise']);
        return view('admin.signalements.show', compact('signalement'));
    }

    public function updateStatut(Request $request, SignalementPanne $signalement)
    {
        $request->validate([
            'statut' => 'required|in:en_attente,en_cours,resolu',
            'commentaire_admin' => 'nullable|string',
        ]);

        $ancienStatut = $signalement->statut;
        $nouveauStatut = $request->statut;

        // Mettre à jour le signalement
        $signalement->update([
            'statut' => $nouveauStatut,
            'commentaire_admin' => $request->commentaire_admin,
            'date_resolution' => $nouveauStatut === 'resolu' ? now() : null,
        ]);

        // Charger le camion associé
        $camion = $signalement->camion;

        // Logique de changement de statut du camion
        if ($nouveauStatut === 'en_cours' && $ancienStatut !== 'en_cours') {
            // Passer le camion en maintenance quand le signalement est en cours
            $camion->update(['statut' => 'maintenance']);
            $message = 'Signalement mis en cours et camion passé en maintenance.';
        } 
        elseif ($nouveauStatut === 'resolu' && $ancienStatut !== 'resolu') {
            // Déterminer le statut du camion selon l'assignation
            if ($camion->franchise_id) {
                // Si assigné à une franchise, passer en mission
                $camion->update(['statut' => 'en_mission']);
                $message = 'Signalement résolu et camion remis en mission.';
            } else {
                // Si non assigné, passer en disponible
                $camion->update(['statut' => 'disponible']);
                $message = 'Signalement résolu et camion disponible.';
            }
        }
        else {
            $message = 'Statut du signalement mis à jour avec succès.';
        }

        return redirect()->route('admin.signalements.show', $signalement)
                        ->with('success', $message);
    }
}