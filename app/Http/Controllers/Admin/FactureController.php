<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facture;
use App\Models\Franchise;
use Illuminate\Http\Request;

class FactureController extends Controller
{
    public function index(Request $request)
    {
        $query = Facture::with(['franchise'])
            ->whereHas('franchise', function($q) {
                $q->where('actif', true); // Seulement les franchises actives
            });

        // Filtres
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('franchise')) {
            $query->where('franchise_id', $request->franchise);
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
            'total_factures' => Facture::whereHas('franchise', function($q) {
                $q->where('actif', true);
            })->count(),
            
            'factures_payees' => Facture::whereHas('franchise', function($q) {
                $q->where('actif', true);
            })->where('statut', 'payee')->count(),
            
            'factures_en_attente' => Facture::whereHas('franchise', function($q) {
                $q->where('actif', true);
            })->where('statut', 'en_attente')->count(),
            
            'montant_total_paye' => Facture::whereHas('franchise', function($q) {
                $q->where('actif', true);
            })->where('statut', 'payee')->sum('montant_ttc'),
            
            'montant_en_attente' => Facture::whereHas('franchise', function($q) {
                $q->where('actif', true);
            })->where('statut', 'en_attente')->sum('montant_ttc'),
        ];

        $franchises = Franchise::where('actif', true)->get();

        return view('admin.factures.index', compact('factures', 'stats', 'franchises'));
    }

    public function show(Facture $facture)
    {
        $facture->load(['franchise', 'commande.details.produit', 'commande.entrepot', 'commande.entrepotRetrait']);
        
        return view('admin.factures.show', compact('facture'));
    }

    public function marquerPayee(Request $request, Facture $facture)
    {
        $request->validate([
            'mode_paiement' => 'required|in:virement,carte,prelevement,cheque',
            'reference_paiement' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000'
        ]);

        $facture->update([
            'statut' => 'payee',
            'date_paiement' => now(),
            'mode_paiement' => $request->mode_paiement,
            'reference_paiement' => $request->reference_paiement,
            'notes' => $request->notes ?? $facture->notes
        ]);

        // Log pour traçabilité
        \Log::info('Facture marquée comme payée par admin', [
            'facture_id' => $facture->id,
            'admin_user' => auth()->user()->name,
            'montant' => $facture->montant_ttc,
            'franchise' => $facture->franchise->nom_entreprise
        ]);

        return redirect()->back()->with('success', 'Facture marquée comme payée.');
    }

    public function annuler(Request $request, Facture $facture)
    {
        $request->validate([
            'motif' => 'required|string|max:500'
        ]);

        if ($facture->statut === 'payee') {
            return redirect()->back()->with('error', 'Impossible d\'annuler une facture déjà payée.');
        }

        $facture->update([
            'statut' => 'annulee',
            'notes' => ($facture->notes ? $facture->notes . "\n\n" : '') . 
                      "Annulée le " . now()->format('d/m/Y à H:i') . " - Motif: " . $request->motif
        ]);

        // Log pour traçabilité
        \Log::info('Facture annulée par admin', [
            'facture_id' => $facture->id,
            'admin_user' => auth()->user()->name,
            'motif' => $request->motif,
            'franchise' => $facture->franchise->nom_entreprise
        ]);

        return redirect()->back()->with('success', 'Facture annulée.');
    }
}