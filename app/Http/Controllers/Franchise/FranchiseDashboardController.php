<?php

namespace App\Http\Controllers\Franchise;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Vente;
use App\Models\Produit;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class FranchiseDashboardController extends Controller
{
    public function index()
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        $stats = $this->getStats($franchise);
        $chartsData = $this->getChartsData($franchise);
        $recentCommandes = $this->getRecentCommandes($franchise);
        $commandes_recentes = $recentCommandes; // Alias pour la vue
        $alertes = $this->getAlertes($franchise);
        $camions = $franchise->camions()->get();

        return view('franchise.dashboard', compact('franchise', 'stats', 'chartsData', 'recentCommandes', 'commandes_recentes', 'alertes', 'camions'));
    }

    private function getStats($franchise)
    {
        $currentMonth = now()->startOfMonth();
        $lastMonth = now()->subMonth()->startOfMonth();

        return [
            // Commandes
            'commandes_mois' => Commande::where('franchise_id', $franchise->id)
                ->whereDate('date_commande', '>=', $currentMonth)
                ->count(),
            'commandes_mensuelles' => Commande::where('franchise_id', $franchise->id)
                ->whereDate('date_commande', '>=', $currentMonth)
                ->count(),
            'commandes_attente' => Commande::where('franchise_id', $franchise->id)
                ->where('statut', 'en_attente')
                ->count(),

            // Ventes
            'ca_mois' => Vente::where('franchise_id', $franchise->id)
                ->whereDate('date_vente', '>=', $currentMonth)
                ->sum('montant_total') ?? 0,
            'ventes_mensuelles' => Vente::where('franchise_id', $franchise->id)
                ->whereDate('date_vente', '>=', $currentMonth)
                ->sum('montant_total') ?? 0,
            'ca_mois_precedent' => Vente::where('franchise_id', $franchise->id)
                ->whereBetween('date_vente', [$lastMonth, $currentMonth])
                ->sum('montant_total') ?? 0,

            // Respect ratio 80/20
            'ratio_respect' => $this->calculateRatioCompliance($franchise),
            
            // Stock disponible
            'stock_produits' => Stock::whereHas('produit', function($q) {
                $q->where('actif', true);
            })->where('entrepot_id', $franchise->entrepot_id ?? 1)
            ->sum('quantite_disponible') ?? 0,

            // Camions
            'camions_attribues' => $franchise->camions()->count(),
            
            // Commission (4% du CA du mois actuel)
            'commission_due' => (Vente::where('franchise_id', $franchise->id)
                ->whereDate('date_vente', '>=', $currentMonth)
                ->sum('montant_total') ?? 0) * 0.04,
        ];
    }

    private function getChartsData($franchise)
    {
        // Données pour les graphiques des 7 derniers jours
        $dates = collect(range(6, 0))->map(function ($daysBack) {
            return now()->subDays($daysBack);
        });

        $ventesParJour = $dates->map(function ($date) use ($franchise) {
            return Vente::where('franchise_id', $franchise->id)
                ->whereDate('date_vente', $date)
                ->sum('montant_total') ?? 0;
        });

        $commandesParJour = $dates->map(function ($date) use ($franchise) {
            return Commande::where('franchise_id', $franchise->id)
                ->whereDate('date_commande', $date)
                ->count();
        });

        return [
            'labels' => $dates->map(function ($date) {
                return $date->format('d/m');
            })->toArray(),
            'ventes' => $ventesParJour->toArray(),
            'commandes' => $commandesParJour->toArray(),
        ];
    }

    private function getRecentCommandes($franchise)
    {
        return Commande::with(['details.produit', 'entrepot'])
            ->where('franchise_id', $franchise->id)
            ->orderBy('date_commande', 'desc')
            ->limit(5)
            ->get();
    }

    private function getAlertes($franchise)
    {
        $alertes = [];

        // Alerte ratio 80/20
        $ratioCompliance = $this->calculateRatioCompliance($franchise);
        if ($ratioCompliance < 80) {
            $alertes[] = [
                'type' => 'warning',
                'message' => "Attention ! Votre ratio d'achat DrivnCook est de {$ratioCompliance}%. Vous devez acheter au moins 80% chez DrivnCook."
            ];
        }

        // Alertes de stock faible (si entrepôt assigné)
        if ($franchise->entrepot_id) {
            $stocksFaibles = Stock::with('produit')
                ->where('entrepot_id', $franchise->entrepot_id)
                ->whereRaw('quantite_disponible <= seuil_alerte')
                ->count();

            if ($stocksFaibles > 0) {
                $alertes[] = [
                    'type' => 'danger',
                    'message' => "Stock faible sur {$stocksFaibles} produit(s). Pensez à commander."
                ];
            }
        }

        // Commandes en attente
        $commandesEnAttente = Commande::where('franchise_id', $franchise->id)
            ->where('statut', 'en_attente')
            ->count();

        if ($commandesEnAttente > 0) {
            $alertes[] = [
                'type' => 'info',
                'message' => "Vous avez {$commandesEnAttente} commande(s) en attente de traitement."
            ];
        }

        return $alertes;
    }

    private function calculateRatioCompliance($franchise)
    {
        $currentMonth = now()->startOfMonth();
        
        $totalAchats = Commande::where('franchise_id', $franchise->id)
            ->whereDate('date_commande', '>=', $currentMonth)
            ->sum('montant_total') ?? 0;

        if ($totalAchats == 0) {
            return 100; // Pas d'achats ce mois, pas de problème
        }

        $achatsDrivnCook = Commande::where('franchise_id', $franchise->id)
            ->whereDate('date_commande', '>=', $currentMonth)
            ->sum('montant_drivncook') ?? 0;

        return round(($achatsDrivnCook / $totalAchats) * 100, 1);
    }
}