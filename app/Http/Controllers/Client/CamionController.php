<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Camion;
use App\Models\Menu;
use App\Models\Plat;
use Illuminate\Http\Request;

class CamionController extends Controller
{
    public function show(Camion $camion)
    {
        // Vérifier que le camion est en service
        if (!$camion->en_service || !$camion->franchise_id) {
            return redirect()->route('client.home')->with('error', 'Ce camion n\'est pas disponible actuellement.');
        }

        $camion->load(['franchise']);

        // Récupérer les menus de la franchise du camion
        $menus = Menu::where('franchise_id', $camion->franchise_id)
                    ->where('actif', true)
                    ->with(['plats' => function($query) {
                        $query->where('disponible', true)->orderBy('ordre');
                    }])
                    ->ordonne()
                    ->get();

        // Récupérer les plats populaires
        $platsPopulaires = Plat::whereHas('menu', function($query) use ($camion) {
                                  $query->where('franchise_id', $camion->franchise_id);
                              })
                              ->where('disponible', true)
                              ->where('populaire', true)
                              ->orderBy('ordre')
                              ->take(6)
                              ->get();

        // Vérifier si le camion est ouvert maintenant
        $now = now()->format('H:i:s');
        $isOpen = $now >= $camion->heure_ouverture && $now <= $camion->heure_fermeture;

        return view('client.camion.show', compact('camion', 'menus', 'platsPopulaires', 'isOpen'));
    }

    public function menu(Camion $camion, Menu $menu)
    {
        // Vérifier que le menu appartient à la franchise du camion
        if ($menu->franchise_id !== $camion->franchise_id) {
            return redirect()->route('client.camion.show', $camion)->with('error', 'Ce menu n\'est pas disponible sur ce camion.');
        }

        $camion->load(['franchise']);
        $menu->load(['plats' => function($query) {
            $query->where('disponible', true)->orderBy('ordre');
        }]);

        return view('client.camion.menu', compact('camion', 'menu'));
    }

    public function plat(Camion $camion, Plat $plat)
    {
        // Vérifier que le plat appartient à la franchise du camion
        $platExists = Plat::whereHas('menu', function($query) use ($camion) {
                           $query->where('franchise_id', $camion->franchise_id);
                       })
                       ->where('id', $plat->id)
                       ->where('disponible', true)
                       ->exists();

        if (!$platExists) {
            return redirect()->route('client.camion.show', $camion)->with('error', 'Ce plat n\'est pas disponible sur ce camion.');
        }

        $camion->load(['franchise']);
        $plat->load(['menu']);

        return view('client.camion.plat', compact('camion', 'plat'));
    }

    public function horaires(Camion $camion)
    {
        // Générer les créneaux horaires disponibles pour les 7 prochains jours
        $creneaux = [];
        
        for ($i = 0; $i < 7; $i++) {
            $date = now()->addDays($i);
            $dateStr = $date->format('Y-m-d');
            $dateFr = $date->locale('fr')->isoFormat('dddd DD MMMM YYYY');
            
            $creneauxJour = [];
            
            // Créer des créneaux de 15 minutes entre l'ouverture et la fermeture
            $ouverture = \Carbon\Carbon::createFromFormat('H:i:s', $camion->heure_ouverture);
            $fermeture = \Carbon\Carbon::createFromFormat('H:i:s', $camion->heure_fermeture);
            
            $current = $ouverture->copy();
            while ($current->lt($fermeture)) {
                // Si c'est aujourd'hui, ne proposer que les créneaux dans le futur
                $creneauDateTime = $date->copy()->setTimeFrom($current);
                if ($i == 0 && $creneauDateTime->lt(now()->addMinutes(30))) {
                    $current->addMinutes(15);
                    continue;
                }
                
                $creneauxJour[] = [
                    'heure' => $current->format('H:i'),
                    'datetime' => $creneauDateTime->format('Y-m-d H:i:s'),
                    'disponible' => true // TODO: Vérifier les commandes existantes
                ];
                
                $current->addMinutes(15);
            }
            
            if (!empty($creneauxJour)) {
                $creneaux[$dateStr] = [
                    'date' => $dateStr,
                    'date_fr' => $dateFr,
                    'creneaux' => $creneauxJour
                ];
            }
        }

        return response()->json($creneaux);
    }
}