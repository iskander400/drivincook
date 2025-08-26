<?php

namespace App\Services;

use App\Models\Franchise;
use App\Models\Commande;
use Carbon\Carbon;

class RatioControlService
{
    const RATIO_REQUIS = 80;

    public function checkComplianceForFranchise(Franchise $franchise, $periode = 'mois_courant')
    {
        $dateDebut = $this->getDateDebut($periode);
        $dateFin = $this->getDateFin($periode);

        return $this->calculateRatio($franchise, $dateDebut, $dateFin);
    }

    public function checkComplianceForPeriod(Franchise $franchise, Carbon $dateDebut, Carbon $dateFin)
    {
        return $this->calculateRatio($franchise, $dateDebut, $dateFin);
    }

    public function getAllFranchisesCompliance($periode = 'mois_courant')
    {
        $franchises = Franchise::where('actif', true)->get();
        $results = [];

        foreach ($franchises as $franchise) {
            $results[] = [
                'franchise' => $franchise,
                'compliance' => $this->checkComplianceForFranchise($franchise, $periode)
            ];
        }

        return $results;
    }

    public function getFranchisesNonConformes($periode = 'mois_courant')
    {
        $allCompliances = $this->getAllFranchisesCompliance($periode);
        
        return array_filter($allCompliances, function($item) {
            return !$item['compliance']['conforme'];
        });
    }

    public function generateAlert(Franchise $franchise, $complianceData)
    {
        if (!$complianceData['conforme']) {
            return [
                'type' => 'danger',
                'titre' => 'Ratio d\'achat non conforme',
                'message' => "Votre ratio d'achat DrivnCook est de {$complianceData['ratio']}%. " .
                           "Vous devez atteindre au moins " . self::RATIO_REQUIS . "%. " .
                           "Il vous manque {$complianceData['ecart_requis']}% pour être conforme.",
                'montant_manquant' => $this->calculateMontantManquant($complianceData),
                'recommandations' => $this->generateRecommandations($complianceData)
            ];
        }

        return [
            'type' => 'success',
            'titre' => 'Ratio d\'achat conforme',
            'message' => "Félicitations ! Votre ratio d'achat DrivnCook est de {$complianceData['ratio']}%. " .
                        "Vous respectez la règle des " . self::RATIO_REQUIS . "%.",
            'marge_securite' => $complianceData['ratio'] - self::RATIO_REQUIS
        ];
    }

    public function getHistoriqueCompliance(Franchise $franchise, $nombreMois = 12)
    {
        $historique = [];
        
        for ($i = $nombreMois - 1; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $dateDebut = $date->copy()->startOfMonth();
            $dateFin = $date->copy()->endOfMonth();
            
            $compliance = $this->calculateRatio($franchise, $dateDebut, $dateFin);
            
            $historique[] = [
                'mois' => $date->format('Y-m'),
                'mois_libelle' => $date->format('F Y'),
                'compliance' => $compliance
            ];
        }

        return $historique;
    }

    public function predictNextMonthCompliance(Franchise $franchise)
    {
        $historiqueCompliance = $this->getHistoriqueCompliance($franchise, 6);
        $ratios = array_column(array_column($historiqueCompliance, 'compliance'), 'ratio');
        
        if (count($ratios) >= 3) {
            $tendance = $this->calculateTendance($ratios);
            $ratioActuel = end($ratios);
            $ratioPrevisionnel = $ratioActuel + $tendance;
            
            return [
                'ratio_previsionnel' => max(0, min(100, $ratioPrevisionnel)),
                'tendance' => $tendance,
                'conforme_prevu' => $ratioPrevisionnel >= self::RATIO_REQUIS,
                'risque' => $ratioPrevisionnel < self::RATIO_REQUIS ? 'élevé' : 
                           ($ratioPrevisionnel < self::RATIO_REQUIS + 10 ? 'moyen' : 'faible')
            ];
        }

        return null;
    }

    private function calculateRatio(Franchise $franchise, Carbon $dateDebut, Carbon $dateFin)
    {
        $commandes = Commande::where('franchise_id', $franchise->id)
            ->whereBetween('date_commande', [$dateDebut, $dateFin])
            ->get();

        $totalAchats = $commandes->sum('montant_total');
        $achatsDrivnCook = $commandes->sum('montant_drivncook');
        $achatsLibres = $commandes->sum('montant_libre');

        if ($totalAchats == 0) {
            return [
                'total_achats' => 0,
                'achats_drivncook' => 0,
                'achats_libres' => 0,
                'ratio' => 100, // Pas d'achats = conforme par défaut
                'conforme' => true,
                'ecart_requis' => 0,
                'nombre_commandes' => 0,
                'periode' => [
                    'debut' => $dateDebut->format('Y-m-d'),
                    'fin' => $dateFin->format('Y-m-d')
                ]
            ];
        }

        $ratio = ($achatsDrivnCook / $totalAchats) * 100;
        $ecartRequis = max(0, self::RATIO_REQUIS - $ratio);

        return [
            'total_achats' => $totalAchats,
            'achats_drivncook' => $achatsDrivnCook,
            'achats_libres' => $achatsLibres,
            'ratio' => round($ratio, 2),
            'conforme' => $ratio >= self::RATIO_REQUIS,
            'ecart_requis' => round($ecartRequis, 2),
            'nombre_commandes' => $commandes->count(),
            'periode' => [
                'debut' => $dateDebut->format('Y-m-d'),
                'fin' => $dateFin->format('Y-m-d')
            ]
        ];
    }

    private function calculateMontantManquant($complianceData)
    {
        if ($complianceData['conforme']) {
            return 0;
        }

        $totalAchats = $complianceData['total_achats'];
        $achatsDrivnCookActuels = $complianceData['achats_drivncook'];
        
        // Montant DrivnCook nécessaire pour atteindre 80%
        $achatsDrivnCookRequis = $totalAchats * (self::RATIO_REQUIS / 100);
        
        return max(0, $achatsDrivnCookRequis - $achatsDrivnCookActuels);
    }

    private function generateRecommandations($complianceData)
    {
        $recommendations = [];
        
        if (!$complianceData['conforme']) {
            $montantManquant = $this->calculateMontantManquant($complianceData);
            
            $recommendations[] = "Augmentez vos achats DrivnCook de " . number_format($montantManquant, 2) . "€ pour être conforme.";
            
            if ($complianceData['ratio'] < 50) {
                $recommendations[] = "Votre ratio est très faible. Privilégiez les produits DrivnCook pour vos prochaines commandes.";
            } elseif ($complianceData['ratio'] < 70) {
                $recommendations[] = "Vous êtes proche de la conformité. Quelques commandes DrivnCook supplémentaires suffiront.";
            }
            
            $recommendations[] = "Consultez notre catalogue DrivnCook pour découvrir nos offres avantageuses.";
            $recommendations[] = "Contactez votre conseiller commercial pour un accompagnement personnalisé.";
        }

        return $recommendations;
    }

    private function getDateDebut($periode)
    {
        switch ($periode) {
            case 'mois_courant':
                return now()->startOfMonth();
            case 'mois_precedent':
                return now()->subMonth()->startOfMonth();
            case 'trimestre_courant':
                return now()->startOfQuarter();
            case 'annee_courante':
                return now()->startOfYear();
            default:
                return now()->startOfMonth();
        }
    }

    private function getDateFin($periode)
    {
        switch ($periode) {
            case 'mois_courant':
                return now()->endOfMonth();
            case 'mois_precedent':
                return now()->subMonth()->endOfMonth();
            case 'trimestre_courant':
                return now()->endOfQuarter();
            case 'annee_courante':
                return now()->endOfYear();
            default:
                return now()->endOfMonth();
        }
    }

    private function calculateTendance($ratios)
    {
        $n = count($ratios);
        if ($n < 2) return 0;
        
        $sumX = 0;
        $sumY = 0;
        $sumXY = 0;
        $sumXX = 0;
        
        for ($i = 0; $i < $n; $i++) {
            $x = $i + 1;
            $y = $ratios[$i];
            
            $sumX += $x;
            $sumY += $y;
            $sumXY += $x * $y;
            $sumXX += $x * $x;
        }
        
        // Calcul de la pente de la régression linéaire
        $slope = ($n * $sumXY - $sumX * $sumY) / ($n * $sumXX - $sumX * $sumX);
        
        return round($slope, 2);
    }
}