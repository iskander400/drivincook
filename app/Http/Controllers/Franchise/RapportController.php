<?php

namespace App\Http\Controllers\Franchise;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Vente;
use App\Models\CommandeDetail;
use App\Models\VenteDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class RapportController extends Controller
{
    public function index()
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        return view('franchise.rapports.index', compact('franchise'));
    }

    public function generateCommandes(Request $request)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        $request->validate([
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'format' => 'required|in:pdf'
        ]);

        $dateDebut = Carbon::parse($request->date_debut);
        $dateFin = Carbon::parse($request->date_fin);

        $commandes = Commande::with(['details.produit', 'entrepot'])
            ->where('franchise_id', $franchise->id)
            ->whereBetween('date_commande', [$dateDebut, $dateFin])
            ->orderBy('date_commande', 'desc')
            ->get();

        $stats = [
            'total_commandes' => $commandes->count(),
            'montant_total' => $commandes->sum('montant_total'),
            'montant_drivncook' => $commandes->sum('montant_drivncook'),
            'montant_libre' => $commandes->sum('montant_libre'),
            'commandes_livrees' => $commandes->where('statut', 'livree')->count(),
            'commandes_attente' => $commandes->where('statut', '!=', 'livree')->count()
        ];

        return $this->generateCommandesPDF($commandes, $stats, $dateDebut, $dateFin, $franchise);
    }

    public function generateVentes(Request $request)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        $request->validate([
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'format' => 'required|in:pdf'
        ]);

        $dateDebut = Carbon::parse($request->date_debut);
        $dateFin = Carbon::parse($request->date_fin);

        $ventes = Vente::with(['details.produit'])
            ->where('franchise_id', $franchise->id)
            ->whereBetween('date_vente', [$dateDebut, $dateFin])
            ->orderBy('date_vente', 'desc')
            ->get();

        // Simplification temporaire pour le debug
        $stats = [
            'total_ventes' => $ventes->count(),
            'ca_total' => $ventes->sum('montant_total'),
            'panier_moyen' => $ventes->count() > 0 ? $ventes->avg('montant_total') : 0
        ];

        return $this->generateVentesPDF($ventes, $stats, $dateDebut, $dateFin, $franchise);
    }

    public function generateRatio(Request $request)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        $request->validate([
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'format' => 'required|in:pdf'
        ]);

        $dateDebut = Carbon::parse($request->date_debut);
        $dateFin = Carbon::parse($request->date_fin);

        $commandes = Commande::where('franchise_id', $franchise->id)
            ->whereBetween('date_commande', [$dateDebut, $dateFin])
            ->get();

        $ratioData = $this->calculateRatioCompliance($franchise, $dateDebut, $dateFin);

        return $this->generateRatioPDF($ratioData, $dateDebut, $dateFin, $franchise);
    }

    private function getCommandesStats($franchise, $dateDebut, $dateFin)
    {
        $commandes = Commande::where('franchise_id', $franchise->id)
            ->whereBetween('date_commande', [$dateDebut, $dateFin]);

        return [
            'total_commandes' => $commandes->count(),
            'montant_total' => $commandes->sum('montant_total'),
            'montant_drivncook' => $commandes->sum('montant_drivncook'),
            'montant_libre' => $commandes->sum('montant_libre'),
            'commandes_par_statut' => $commandes->groupBy('statut')
                ->map(function($group) {
                    return [
                        'count' => $group->count(),
                        'montant' => $group->sum('montant_total')
                    ];
                })
        ];
    }

    private function getVentesStats($franchise, $dateDebut, $dateFin)
    {
        $ventes = Vente::where('franchise_id', $franchise->id)
            ->whereBetween('date_vente', [$dateDebut, $dateFin]);

        return [
            'total_ventes' => $ventes->count(),
            'chiffre_affaires' => $ventes->sum('montant_total'),
            'panier_moyen' => $ventes->count() > 0 ? $ventes->sum('montant_total') / $ventes->count() : 0,
            'ventes_par_mode_paiement' => $ventes->groupBy('mode_paiement')
                ->map(function($group) {
                    return [
                        'count' => $group->count(),
                        'montant' => $group->sum('montant_total')
                    ];
                })
        ];
    }

    private function calculateRatioCompliance($franchise, $dateDebut, $dateFin)
    {
        $commandes = Commande::where('franchise_id', $franchise->id)
            ->whereBetween('date_commande', [$dateDebut, $dateFin])
            ->get();

        $totalAchats = $commandes->sum('montant_total');
        $achatsDrivnCook = $commandes->sum('montant_drivncook');
        $achatsLibres = $commandes->sum('montant_libre');

        $ratio = $totalAchats > 0 ? ($achatsDrivnCook / $totalAchats) * 100 : 100;

        $commandesParMois = $commandes->groupBy(function($commande) {
            return $commande->date_commande->format('Y-m');
        })->map(function($commandesMois) {
            $totalMois = $commandesMois->sum('montant_total');
            $drivnCookMois = $commandesMois->sum('montant_drivncook');
            return [
                'total' => $totalMois,
                'drivncook' => $drivnCookMois,
                'libre' => $commandesMois->sum('montant_libre'),
                'ratio' => $totalMois > 0 ? ($drivnCookMois / $totalMois) * 100 : 100,
                'conforme' => $totalMois > 0 ? ($drivnCookMois / $totalMois) * 100 >= 80 : true
            ];
        });

        return [
            'total_achats' => $totalAchats,
            'achats_drivncook' => $achatsDrivnCook,
            'achats_libres' => $achatsLibres,
            'ratio_global' => $ratio,
            'conforme' => $ratio >= 80,
            'ecart_requis' => max(0, 80 - $ratio),
            'commandes_par_mois' => $commandesParMois
        ];
    }

    private function generateCommandesCSV($commandes, $stats, $dateDebut, $dateFin)
    {
        $filename = "rapport_commandes_{$dateDebut->format('Y-m-d')}_{$dateFin->format('Y-m-d')}.csv";
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($commandes, $stats) {
            $file = fopen('php://output', 'w');
            
            // BOM pour UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // En-têtes
            fputcsv($file, [
                'Numéro commande',
                'Date',
                'Statut',
                'Montant total',
                'Montant DrivnCook',
                'Montant libre',
                'Ratio DrivnCook (%)',
                'Nombre produits'
            ], ';');

            // Données
            foreach ($commandes as $commande) {
                $ratio = $commande->montant_total > 0 ? 
                    round(($commande->montant_drivncook / $commande->montant_total) * 100, 2) : 0;
                
                fputcsv($file, [
                    $commande->numero_commande,
                    $commande->date_commande->format('d/m/Y'),
                    $commande->statut,
                    number_format($commande->montant_total, 2, ',', ' '),
                    number_format($commande->montant_drivncook, 2, ',', ' '),
                    number_format($commande->montant_libre, 2, ',', ' '),
                    $ratio,
                    $commande->details->count()
                ], ';');
            }

            // Ligne de totaux
            fputcsv($file, [], ';');
            fputcsv($file, [
                'TOTAUX',
                '',
                '',
                number_format($stats['montant_total'], 2, ',', ' '),
                number_format($stats['montant_drivncook'], 2, ',', ' '),
                number_format($stats['montant_libre'], 2, ',', ' '),
                $stats['montant_total'] > 0 ? 
                    round(($stats['montant_drivncook'] / $stats['montant_total']) * 100, 2) : 0,
                $stats['total_commandes']
            ], ';');

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    private function generateVentesCSV($ventes, $stats, $dateDebut, $dateFin)
    {
        $filename = "rapport_ventes_{$dateDebut->format('Y-m-d')}_{$dateFin->format('Y-m-d')}.csv";
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($ventes, $stats) {
            $file = fopen('php://output', 'w');
            
            // BOM pour UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // En-têtes
            fputcsv($file, [
                'Numéro vente',
                'Date',
                'Client',
                'Téléphone',
                'Mode paiement',
                'Montant total',
                'Nombre produits'
            ], ';');

            // Données
            foreach ($ventes as $vente) {
                fputcsv($file, [
                    $vente->numero_vente,
                    $vente->date_vente->format('d/m/Y'),
                    $vente->client_nom ?: 'Non renseigné',
                    $vente->client_telephone ?: '',
                    ucfirst($vente->mode_paiement),
                    number_format($vente->montant_total, 2, ',', ' '),
                    $vente->details->count()
                ], ';');
            }

            // Ligne de totaux
            fputcsv($file, [], ';');
            fputcsv($file, [
                'TOTAUX',
                '',
                '',
                '',
                '',
                number_format($stats['chiffre_affaires'], 2, ',', ' '),
                $stats['total_ventes']
            ], ';');

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    private function generateRatioCSV($ratioData, $dateDebut, $dateFin)
    {
        $filename = "rapport_ratio_80-20_{$dateDebut->format('Y-m-d')}_{$dateFin->format('Y-m-d')}.csv";
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($ratioData) {
            $file = fopen('php://output', 'w');
            
            // BOM pour UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Résumé global
            fputcsv($file, ['RÉSUMÉ GLOBAL'], ';');
            fputcsv($file, ['Total achats', number_format($ratioData['total_achats'], 2, ',', ' ') . '€'], ';');
            fputcsv($file, ['Achats DrivnCook', number_format($ratioData['achats_drivncook'], 2, ',', ' ') . '€'], ';');
            fputcsv($file, ['Achats libres', number_format($ratioData['achats_libres'], 2, ',', ' ') . '€'], ';');
            fputcsv($file, ['Ratio DrivnCook', round($ratioData['ratio_global'], 2) . '%'], ';');
            fputcsv($file, ['Conformité', $ratioData['conforme'] ? 'OUI' : 'NON'], ';');
            fputcsv($file, [], ';');
            
            // Détail par mois
            fputcsv($file, ['DÉTAIL PAR MOIS'], ';');
            fputcsv($file, [
                'Mois',
                'Total achats',
                'Achats DrivnCook',
                'Achats libres',
                'Ratio (%)',
                'Conforme'
            ], ';');

            foreach ($ratioData['commandes_par_mois'] as $mois => $data) {
                fputcsv($file, [
                    $mois,
                    number_format($data['total'], 2, ',', ' '),
                    number_format($data['drivncook'], 2, ',', ' '),
                    number_format($data['libre'], 2, ',', ' '),
                    round($data['ratio'], 2),
                    $data['conforme'] ? 'OUI' : 'NON'
                ], ';');
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    private function generateCommandesPDF($commandes, $stats, $dateDebut, $dateFin, $franchise)
    {
        $data = [
            'commandes' => $commandes,
            'stats' => $stats,
            'franchise' => $franchise,
            'dateDebut' => $dateDebut,
            'dateFin' => $dateFin,
            'title' => 'Rapport des Commandes'
        ];

        $pdf = Pdf::loadView('franchise.rapports.commandes-pdf', $data);
        $pdf->setPaper('A4', 'portrait');
        $filename = "rapport-commandes-{$franchise->numero_franchise}-{$dateDebut->format('Y-m-d')}-{$dateFin->format('Y-m-d')}.pdf";
        
        return $pdf->stream($filename);
    }

    private function generateVentesPDF($ventes, $stats, $dateDebut, $dateFin, $franchise)
    {
        $data = [
            'ventes' => $ventes,
            'stats' => $stats,
            'franchise' => $franchise,
            'dateDebut' => $dateDebut,
            'dateFin' => $dateFin,
            'title' => 'Rapport des Ventes'
        ];

        $pdf = Pdf::loadView('franchise.rapports.ventes-pdf', $data);
        $pdf->setPaper('A4', 'portrait');
        $filename = "rapport-ventes-{$franchise->numero_franchise}-{$dateDebut->format('Y-m-d')}-{$dateFin->format('Y-m-d')}.pdf";
        
        return $pdf->stream($filename);
    }

    private function generateRatioPDF($ratioData, $dateDebut, $dateFin, $franchise)
    {
        $data = [
            'ratioData' => $ratioData,
            'franchise' => $franchise,
            'dateDebut' => $dateDebut,
            'dateFin' => $dateFin,
            'title' => 'Rapport Ratio 80/20'
        ];

        $pdf = Pdf::loadView('franchise.rapports.ratio-pdf', $data);
        $pdf->setPaper('A4', 'portrait');
        $filename = "rapport-ratio-{$franchise->numero_franchise}-{$dateDebut->format('Y-m-d')}-{$dateFin->format('Y-m-d')}.pdf";
        
        return $pdf->stream($filename);
    }
}