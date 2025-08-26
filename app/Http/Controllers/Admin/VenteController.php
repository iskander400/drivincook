<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vente;
use App\Models\Franchise;
use App\Models\VenteDetail;
use App\Models\Produit;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class VenteController extends Controller
{
    public function index(Request $request)
    {
        $query = Vente::with(['franchise.user', 'details.produit']);
        
        // Filtres
        if ($request->filled('mois')) {
            $mois = Carbon::parse($request->mois);
            $query->whereMonth('date_vente', $mois->month)
                  ->whereYear('date_vente', $mois->year);
        } else {
            // Par défaut : mois actuel
            $query->whereMonth('date_vente', now()->month)
                  ->whereYear('date_vente', now()->year);
        }
        
        if ($request->filled('franchise_id')) {
            $query->where('franchise_id', $request->franchise_id);
        }
        
        if ($request->filled('ca_min')) {
            $query->where('montant_total', '>=', $request->ca_min);
        }
        
        if ($request->filled('ca_max')) {
            $query->where('montant_total', '<=', $request->ca_max);
        }
        
        $ventes = $query->orderBy('date_vente', 'desc')->paginate(20);
        
        // Statistiques pour la période sélectionnée
        $moisActuel = $request->filled('mois') ? Carbon::parse($request->mois) : now();
        
        $statsQuery = Vente::whereMonth('date_vente', $moisActuel->month)
                           ->whereYear('date_vente', $moisActuel->year);
        
        if ($request->filled('franchise_id')) {
            $statsQuery->where('franchise_id', $request->franchise_id);
        }
        
        $caTotal = $statsQuery->sum('montant_total') ?: 0;
        $nombreVentes = $statsQuery->count();
        
        $stats = [
            'ca_total' => $caTotal,
            'commission_totale' => $caTotal * 0.04,
            'nombre_ventes' => $nombreVentes,
            'panier_moyen' => $nombreVentes > 0 ? $statsQuery->avg('montant_total') : 0
        ];
        
        // Top produits vendus - seulement si il y a des ventes
        $topProduits = collect();
        if ($nombreVentes > 0) {
            $topProduits = DB::table('vente_details')
                ->join('ventes', 'vente_details.vente_id', '=', 'ventes.id')
                ->join('produits', 'vente_details.produit_id', '=', 'produits.id')
                ->whereMonth('ventes.date_vente', $moisActuel->month)
                ->whereYear('ventes.date_vente', $moisActuel->year)
                ->select('produits.nom', DB::raw('SUM(vente_details.quantite) as total_vendu'))
                ->groupBy('produits.id', 'produits.nom')
                ->orderBy('total_vendu', 'desc')
                ->limit(5)
                ->get();
        }
        
        // Franchisés avec alertes
        $franchisesSansVentes = Franchise::with('user')
            ->whereDoesntHave('ventes', function($q) use ($moisActuel) {
                $q->whereMonth('date_vente', $moisActuel->month)
                  ->whereYear('date_vente', $moisActuel->year);
            })
            ->get();
        
        // Franchisés non conformes (< 80% DrivnCook)
        $franchisesNonConformes = $this->getFranchisesNonConformes($moisActuel);
        
        $franchises = Franchise::with('user')->get();
        
        return view('admin.ventes.index', compact(
            'ventes', 
            'stats', 
            'topProduits', 
            'franchisesSansVentes',
            'franchisesNonConformes',
            'franchises',
            'moisActuel'
        ));
    }
    
    public function show($id)
    {
        $vente = Vente::with(['franchise.user', 'details.produit'])->findOrFail($id);
        return view('admin.ventes.show', compact('vente'));
    }
    
    private function getFranchisesNonConformes($mois)
    {
        return Franchise::with(['user', 'commandes' => function($q) use ($mois) {
            $q->whereMonth('date_commande', $mois->month)
              ->whereYear('date_commande', $mois->year);
        }])
        ->get()
        ->filter(function($franchise) {
            $totalAchats = $franchise->commandes->sum('montant_total');
            $achatsDrivnCook = $franchise->commandes->sum('montant_drivncook');
            $ratio = $totalAchats > 0 ? ($achatsDrivnCook / $totalAchats) * 100 : 100;
            return $ratio < 80 && $totalAchats > 0;
        })
        ->map(function($franchise) {
            $totalAchats = $franchise->commandes->sum('montant_total');
            $achatsDrivnCook = $franchise->commandes->sum('montant_drivncook');
            $franchise->ratio_drivncook = $totalAchats > 0 ? ($achatsDrivnCook / $totalAchats) * 100 : 100;
            return $franchise;
        });
    }
    
    public function calculerRatio($franchiseId, $mois)
    {
        $franchise = Franchise::findOrFail($franchiseId);
        $moisCarbon = Carbon::parse($mois);
        
        $commandes = $franchise->commandes()
            ->whereMonth('date_commande', $moisCarbon->month)
            ->whereYear('date_commande', $moisCarbon->year)
            ->get();
            
        $totalAchats = $commandes->sum('montant_total');
        $achatsDrivnCook = $commandes->sum('montant_drivncook');
        
        return $totalAchats > 0 ? ($achatsDrivnCook / $totalAchats) * 100 : 100;
    }
}