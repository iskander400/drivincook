<?php

namespace App\Http\Controllers\Franchise;

use App\Http\Controllers\Controller;
use App\Services\RatioControlService;
use Illuminate\Http\Request;

class RatioController extends Controller
{
    protected $ratioService;

    public function __construct(RatioControlService $ratioService)
    {
        $this->ratioService = $ratioService;
    }

    public function index()
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        // Compliance du mois courant
        $complianceMoisCourant = $this->ratioService->checkComplianceForFranchise($franchise, 'mois_courant');
        $alerteMoisCourant = $this->ratioService->generateAlert($franchise, $complianceMoisCourant);

        // Compliance du mois précédent
        $complianceMoisPrecedent = $this->ratioService->checkComplianceForFranchise($franchise, 'mois_precedent');

        // Historique des 12 derniers mois
        $historique = $this->ratioService->getHistoriqueCompliance($franchise, 12);

        // Prédiction du mois suivant
        $prediction = $this->ratioService->predictNextMonthCompliance($franchise);

        return view('franchise.ratio.index', compact(
            'franchise',
            'complianceMoisCourant',
            'alerteMoisCourant',
            'complianceMoisPrecedent',
            'historique',
            'prediction'
        ));
    }

    public function analyse(Request $request)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        $request->validate([
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        $dateDebut = \Carbon\Carbon::parse($request->date_debut);
        $dateFin = \Carbon\Carbon::parse($request->date_fin);

        $compliance = $this->ratioService->checkComplianceForPeriod($franchise, $dateDebut, $dateFin);
        $alerte = $this->ratioService->generateAlert($franchise, $compliance);

        // Détail des commandes de la période
        $commandes = \App\Models\Commande::with(['details.produit'])
            ->where('franchise_id', $franchise->id)
            ->whereBetween('date_commande', [$dateDebut, $dateFin])
            ->orderBy('date_commande', 'desc')
            ->get();

        return view('franchise.ratio.analyse', compact(
            'franchise',
            'compliance',
            'alerte',
            'commandes',
            'dateDebut',
            'dateFin'
        ));
    }

    public function widget()
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return response()->json(['error' => 'Franchise non trouvée'], 404);
        }

        $compliance = $this->ratioService->checkComplianceForFranchise($franchise, 'mois_courant');
        $alerte = $this->ratioService->generateAlert($franchise, $compliance);

        return response()->json([
            'compliance' => $compliance,
            'alerte' => $alerte
        ]);
    }

    public function dashboard()
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        // Données pour les graphiques
        $historique = $this->ratioService->getHistoriqueCompliance($franchise, 6);
        
        $chartData = [
            'labels' => array_column($historique, 'mois_libelle'),
            'ratios' => array_column(array_column($historique, 'compliance'), 'ratio'),
            'achats_total' => array_column(array_column($historique, 'compliance'), 'total_achats'),
            'achats_drivncook' => array_column(array_column($historique, 'compliance'), 'achats_drivncook'),
            'achats_libres' => array_column(array_column($historique, 'compliance'), 'achats_libres'),
        ];

        // Statistiques globales
        $stats = [
            'mois_conformes' => count(array_filter($historique, function($h) {
                return $h['compliance']['conforme'];
            })),
            'total_mois' => count($historique),
            'ratio_moyen' => count($historique) > 0 ? 
                array_sum(array_column(array_column($historique, 'compliance'), 'ratio')) / count($historique) : 0,
            'meilleur_ratio' => count($historique) > 0 ? 
                max(array_column(array_column($historique, 'compliance'), 'ratio')) : 0,
            'pire_ratio' => count($historique) > 0 ? 
                min(array_column(array_column($historique, 'compliance'), 'ratio')) : 0,
        ];

        // Compliance actuelle
        $complianceActuelle = $this->ratioService->checkComplianceForFranchise($franchise, 'mois_courant');
        $alerteActuelle = $this->ratioService->generateAlert($franchise, $complianceActuelle);

        return view('franchise.ratio.dashboard', compact(
            'franchise',
            'chartData',
            'stats',
            'complianceActuelle',
            'alerteActuelle',
            'historique'
        ));
    }
}