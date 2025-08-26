<?php

namespace App\Http\Controllers\Franchise;

use App\Http\Controllers\Controller;
use App\Models\Camion;
use Illuminate\Http\Request;

class CamionController extends Controller
{
    public function index()
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        $camions = Camion::where('franchise_id', $franchise->id)
                         ->orderBy('created_at', 'desc')
                         ->get();

        // Statistiques
        $stats = [
            'total_camions' => $camions->count(),
            'camions_actifs' => $camions->where('statut', 'disponible')->count(),
            'camions_maintenance' => $camions->where('statut', 'maintenance')->count(),
            'camions_hors_service' => $camions->where('statut', 'hors_service')->count(),
        ];

        return view('franchise.camions.index', compact('camions', 'stats', 'franchise'));
    }

    public function show(Camion $camion)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise || $camion->franchise_id !== $franchise->id) {
            abort(403, 'Accès non autorisé.');
        }

        // Charger les signalements de pannes
        $camion->load('signalementsPannes');

        return view('franchise.camions.show', compact('camion', 'franchise'));
    }


    public function signalerPanne(Request $request, Camion $camion)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise || $camion->franchise_id !== $franchise->id) {
            abort(403, 'Accès non autorisé.');
        }

        $request->validate([
            'type_panne' => 'required|string|max:255',
            'description' => 'required|string',
            'urgence' => 'required|in:faible,moyenne,haute,critique',
        ]);

        \App\Models\SignalementPanne::create([
            'camion_id' => $camion->id,
            'franchise_id' => $franchise->id,
            'type_panne' => $request->type_panne,
            'description' => $request->description,
            'urgence' => $request->urgence,
        ]);

        return redirect()->route('franchise.camions.show', $camion)
                        ->with('success', 'Panne signalée avec succès. L\'équipe technique sera notifiée.');
    }

    public function carnetEntretien(Camion $camion)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise || $camion->franchise_id !== $franchise->id) {
            abort(403, 'Accès non autorisé.');
        }

        $camion->load(['maintenances' => function($query) {
            $query->orderBy('date_intervention', 'desc');
        }]);

        return view('franchise.camions.carnet', compact('camion', 'franchise'));
    }

}