<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Camion;
use App\Models\Franchise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClientHomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Camion::with(['franchise'])
                      ->where('statut', 'attribue')
                      ->where('en_service', true)
                      ->whereNotNull('franchise_id');

        // Filtre par ville/adresse si fourni
        if ($request->ville) {
            $query->where(function($q) use ($request) {
                $q->where('ville_actuelle', 'LIKE', '%' . $request->ville . '%')
                  ->orWhere('adresse_actuelle', 'LIKE', '%' . $request->ville . '%')
                  ->orWhereHas('franchise', function($subQ) use ($request) {
                      $subQ->where('nom_entreprise', 'LIKE', '%' . $request->ville . '%');
                  });
            });
        }

        $camions = $query->orderBy('derniere_position_maj', 'desc')
                        ->orderBy('created_at', 'desc')
                        ->get();

        // Statistiques pour la page
        $stats = [
            'total_camions' => Camion::where('en_service', true)->count(),
            'franchises_actives' => Franchise::where('actif', true)->count(),
            'villes_couvertes' => Camion::where('en_service', true)
                                       ->whereNotNull('ville_actuelle')
                                       ->distinct('ville_actuelle')
                                       ->count('ville_actuelle')
        ];

        return view('client.home', compact('camions', 'stats'));
    }

    public function camions(Request $request)
    {
        return $this->index($request);
    }

    public function search(Request $request)
    {
        $search = $request->search;
        
        $camions = Camion::with(['franchise'])
                         ->where('en_service', true)
                         ->whereNotNull('franchise_id')
                         ->where(function($query) use ($search) {
                             $query->where('ville_actuelle', 'LIKE', '%' . $search . '%')
                                   ->orWhere('adresse_actuelle', 'LIKE', '%' . $search . '%')
                                   ->orWhereHas('franchise', function($q) use ($search) {
                                       $q->where('nom_entreprise', 'LIKE', '%' . $search . '%');
                                   });
                         })
                         ->get();

        return response()->json([
            'camions' => $camions->map(function($camion) {
                return [
                    'id' => $camion->id,
                    'franchise' => $camion->franchise->nom_entreprise ?? 'Franchise',
                    'adresse' => $camion->adresse_actuelle,
                    'ville' => $camion->ville_actuelle,
                    'latitude' => $camion->latitude,
                    'longitude' => $camion->longitude,
                    'heure_ouverture' => $camion->heure_ouverture,
                    'heure_fermeture' => $camion->heure_fermeture,
                    'en_service' => $camion->en_service
                ];
            })
        ]);
    }
}