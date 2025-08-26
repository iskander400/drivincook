<?php

namespace App\Http\Controllers\Franchise;

use App\Http\Controllers\Controller;
use App\Models\Facture;
use App\Models\Vente;
use Illuminate\Http\Request;
use Carbon\Carbon;

class FactureController extends Controller
{
    public function index(Request $request)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        $query = Facture::where('franchise_id', $franchise->id)
                        ->with(['commande']);

        // Filtres
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('date_facture', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date_facture', '<=', $request->date_fin);
        }

        $factures = $query->orderBy('date_facture', 'desc')->paginate(15);

        // Statistiques
        $stats = [
            'total_factures' => Facture::where('franchise_id', $franchise->id)->count(),
            'factures_en_attente' => Facture::where('franchise_id', $franchise->id)->enAttente()->count(),
            'factures_en_retard' => Facture::where('franchise_id', $franchise->id)->enRetard()->count(),
            'montant_du' => Facture::where('franchise_id', $franchise->id)->enAttente()->sum('montant_ttc'),
            'montant_paye' => Facture::where('franchise_id', $franchise->id)->payees()->sum('montant_ttc'),
        ];

        return view('franchise.factures.index', compact('factures', 'stats', 'franchise'));
    }

    public function show(Facture $facture)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise || $facture->franchise_id !== $franchise->id) {
            abort(403, 'Accès non autorisé.');
        }

        $facture->load(['commande.details.produit']);

        return view('franchise.factures.show', compact('facture', 'franchise'));
    }

    public function marquerPayee(Request $request, Facture $facture)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise || $facture->franchise_id !== $franchise->id) {
            abort(403, 'Accès non autorisé.');
        }

        $request->validate([
            'mode_paiement' => 'required|in:virement,carte,prelevement,cheque',
            'reference_paiement' => 'nullable|string|max:255'
        ]);

        $facture->marquerPayee($request->mode_paiement, $request->reference_paiement);

        return redirect()->back()->with('success', 'Facture marquée comme payée.');
    }

    public function genererRedevancesMensuelles()
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        $moisDernier = now()->subMonth();
        $mois = $moisDernier->month;
        $annee = $moisDernier->year;

        // Vérifier s'il existe déjà une facture de redevance pour ce mois
        $factureExistante = Facture::where('franchise_id', $franchise->id)
                                  ->where('type', 'redevance')
                                  ->where('mois', $mois)
                                  ->where('annee', $annee)
                                  ->first();

        if ($factureExistante) {
            return redirect()->back()->with('info', 'La facture de redevance pour ' . $moisDernier->format('F Y') . ' existe déjà.');
        }

        // Calculer le CA du mois dernier
        $caTotal = Vente::where('franchise_id', $franchise->id)
                        ->whereYear('date_vente', $annee)
                        ->whereMonth('date_vente', $mois)
                        ->sum('montant_total');

        if ($caTotal <= 0) {
            return redirect()->back()->with('warning', 'Aucun chiffre d\'affaires trouvé pour ' . $moisDernier->format('F Y') . '.');
        }

        // Créer la facture de redevance
        $facture = Facture::creerFactureRedevance($franchise, $mois, $annee, $caTotal);

        return redirect()->route('franchise.factures.show', $facture)
                        ->with('success', 'Facture de redevance générée pour ' . $moisDernier->format('F Y') . ' (CA: ' . number_format($caTotal, 2) . '€)');
    }

    public function downloadPdf(Facture $facture)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise || $facture->franchise_id !== $franchise->id) {
            abort(403, 'Accès non autorisé.');
        }

        // TODO: Implémenter la génération PDF
        return redirect()->back()->with('info', 'Génération PDF en cours de développement.');
    }

    public function payerCommission(Request $request)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        // Vérifier s'il y a des redevances impayées (incluant les mois précédents)
        $redevancesImpayees = Facture::where('franchise_id', $franchise->id)
                                    ->where('type', 'redevance')
                                    ->where('statut', 'en_attente')
                                    ->where('date_echeance', '<=', now())
                                    ->orderBy('mois')
                                    ->orderBy('annee')
                                    ->get();

        if ($redevancesImpayees->count() > 0) {
            // Il y a des redevances impayées, créer une facture consolidée
            return $this->creerFactureConsolidee($franchise, $redevancesImpayees);
        }

        // Vérifier s'il y a déjà une facture de commission pour le mois actuel
        $factureExistante = Facture::where('franchise_id', $franchise->id)
                                  ->where('type', 'redevance')
                                  ->where('mois', now()->month)
                                  ->where('annee', now()->year)
                                  ->first();

        if ($factureExistante) {
            // Facture existe déjà, rediriger vers le paiement
            if ($factureExistante->statut === 'en_attente') {
                return redirect()->route('franchise.factures.paiement', $factureExistante);
            } else {
                return redirect()->back()->with('info', 'La commission de ce mois a déjà été payée.');
            }
        }

        // Créer la facture de commission pour le mois actuel
        $caTotal = Vente::where('franchise_id', $franchise->id)
                        ->whereYear('date_vente', now()->year)
                        ->whereMonth('date_vente', now()->month)
                        ->sum('montant_total');

        if ($caTotal <= 0) {
            return redirect()->back()->with('warning', 'Aucun chiffre d\'affaires trouvé pour ce mois.');
        }

        // Créer la facture de redevance
        $facture = Facture::creerFactureRedevance($franchise, now()->month, now()->year, $caTotal);

        // Rediriger immédiatement vers le paiement
        return redirect()->route('franchise.factures.paiement', $facture);
    }

    private function creerFactureConsolidee($franchise, $redevancesImpayees)
    {
        // Calculer le montant total des redevances impayées + CA du mois actuel
        $montantTotalImpaye = $redevancesImpayees->sum('montant_ttc');
        
        // Ajouter le CA du mois actuel s'il y en a un
        $caActuel = Vente::where('franchise_id', $franchise->id)
                         ->whereYear('date_vente', now()->year)
                         ->whereMonth('date_vente', now()->month)
                         ->sum('montant_total');
        
        $commissionActuelle = $caActuel * 0.04;

        // Créer une nouvelle facture consolidée
        $facture = new Facture();
        $facture->franchise_id = $franchise->id;
        $facture->type = 'redevance';
        $facture->mois = now()->month; // Mois actuel
        $facture->annee = now()->year;
        $facture->ca_base = $caActuel;
        $facture->pourcentage_redevance = 4.0;
        $facture->numero_facture = $facture->generateNumeroFacture();
        
        // Montant = redevances impayées + commission du mois actuel
        $facture->montant_ht = $montantTotalImpaye + $commissionActuelle;
        $facture->montant_tva = 0; // Exonéré de TVA
        $facture->montant_ttc = $facture->montant_ht;
        
        $facture->date_facture = now();
        $facture->date_echeance = now()->endOfMonth();
        $facture->statut = 'en_attente';
        
        // Ajouter une note explicative
        $periodesImpayees = $redevancesImpayees->map(function($r) {
            return $r->mois . '/' . $r->annee;
        })->implode(', ');
        
        $facture->notes = "Facture consolidée incluant:\n";
        $facture->notes .= "- Redevances impayées: " . $periodesImpayees . " (" . number_format($montantTotalImpaye, 2) . "€)\n";
        if ($commissionActuelle > 0) {
            $facture->notes .= "- Commission " . now()->format('m/Y') . ": " . number_format($commissionActuelle, 2) . "€\n";
        }
        $facture->notes .= "Total: " . number_format($facture->montant_ttc, 2) . "€";
        
        $facture->save();

        // Marquer les anciennes factures comme annulées (remplacées par la consolidée)
        $redevancesImpayees->each(function($ancienneFacture) {
            $ancienneFacture->update([
                'statut' => 'annulee',
                'notes' => ($ancienneFacture->notes ?: '') . "\nRemplacée par facture consolidée " . now()->format('d/m/Y')
            ]);
        });

        return redirect()->route('franchise.factures.paiement', $facture);
    }
}