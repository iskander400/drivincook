<?php

namespace App\Http\Controllers\Franchise;

use App\Http\Controllers\Controller;
use App\Models\Vente;
use App\Models\VenteDetail;
use App\Models\Produit;
use App\Models\CommandeDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class VenteController extends Controller
{
    public function index(Request $request)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        $query = Vente::with(['details.produit'])
            ->where('franchise_id', $franchise->id);

        if ($request->filled('date_debut')) {
            $query->whereDate('date_vente', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date_vente', '<=', $request->date_fin);
        }

        if ($request->filled('produit_id')) {
            $query->whereHas('details', function($q) use ($request) {
                $q->where('produit_id', $request->produit_id);
            });
        }

        $ventes = $query->orderBy('date_vente', 'desc')->paginate(15);

        $stats = $this->getVenteStats($franchise, $request);
        $produits = Produit::where('actif', true)->orderBy('nom')->get();

        return view('franchise.ventes.index', compact('ventes', 'stats', 'produits', 'franchise'));
    }

    public function create()
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        $produits = Produit::where('actif', true)->orderBy('nom')->get();

        return view('franchise.ventes.create', compact('produits', 'franchise'));
    }

    public function store(Request $request)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        $request->validate([
            'date_vente' => 'required|date|before_or_equal:today',
            'client_nom' => 'nullable|string|max:255',
            'client_telephone' => 'nullable|string|max:20',
            'mode_paiement' => 'required|in:especes,carte,cheque,virement',
            'produits' => 'required|array|min:1',
            'produits.*.id' => 'required|exists:produits,id',
            'produits.*.quantite' => 'required|integer|min:1',
            'produits.*.prix_vente' => 'required|numeric|min:0',
        ]);

        // Vérifier si la commission du mois de la vente a déjà été payée
        $dateVente = \Carbon\Carbon::parse($request->date_vente);
        if ($this->isCommissionPaidForMonth($franchise, $dateVente)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Impossible d\'ajouter une vente pour ce mois car la commission a déjà été payée.');
        }

        // Vérifier le stock avant d'enregistrer la vente
        $erreurs = [];
        foreach ($request->produits as $item) {
            $produit = Produit::findOrFail($item['id']);
            
            // Calculer le stock disponible
            $quantiteLivree = CommandeDetail::whereHas('commande', function($q) use ($franchise) {
                $q->where('franchise_id', $franchise->id)
                  ->where('statut', 'livree');
            })->where('produit_id', $produit->id)->sum('quantite');

            $quantiteVendue = VenteDetail::whereHas('vente', function($q) use ($franchise) {
                $q->where('franchise_id', $franchise->id);
            })->where('produit_id', $produit->id)->sum('quantite');

            $stockDisponible = $quantiteLivree - $quantiteVendue;
            
            // Vérifier si la quantité demandée est disponible
            if ($item['quantite'] > $stockDisponible) {
                $erreurs[] = "Stock insuffisant pour {$produit->nom}. Stock disponible: {$stockDisponible}, Quantité demandée: {$item['quantite']}";
            }
        }

        // Si il y a des erreurs de stock, retourner avec les erreurs
        if (!empty($erreurs)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreurs de stock détectées: ' . implode('; ', $erreurs));
        }

        try {
            DB::beginTransaction();

            $vente = new Vente();
            $vente->numero_vente = $vente->generateNumeroVente();
            $vente->franchise_id = $franchise->id;
            $vente->date_vente = $request->date_vente;
            $vente->client_nom = $request->client_nom;
            $vente->client_telephone = $request->client_telephone;
            $vente->mode_paiement = $request->mode_paiement;
            $vente->notes = $request->notes;
            // Initialiser le montant total à 0 (sera mis à jour après)
            $vente->montant_total = 0;
            $vente->save();

            $montantTotal = 0;

            foreach ($request->produits as $item) {
                $produit = Produit::findOrFail($item['id']);
                $prixTotal = $item['prix_vente'] * $item['quantite'];
                
                VenteDetail::create([
                    'vente_id' => $vente->id,
                    'produit_id' => $item['id'],
                    'quantite' => $item['quantite'],
                    'prix_unitaire' => $item['prix_vente'],
                    'prix_total' => $prixTotal,
                ]);

                $montantTotal += $prixTotal;
            }

            $vente->update(['montant_total' => $montantTotal]);

            DB::commit();

            return redirect()->route('franchise.ventes.show', $vente)
                ->with('success', 'Vente enregistrée avec succès.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de l\'enregistrement de la vente: ' . $e->getMessage());
        }
    }

    public function show(Vente $vente)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise || $vente->franchise_id !== $franchise->id) {
            abort(403, 'Accès non autorisé.');
        }

        $vente->load(['details.produit']);

        return view('franchise.ventes.show', compact('vente', 'franchise'));
    }

    public function edit(Vente $vente)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise || $vente->franchise_id !== $franchise->id) {
            abort(403, 'Accès non autorisé.');
        }

        if ($vente->date_vente->diffInDays(now()) > 7) {
            return redirect()->back()
                ->with('error', 'Les ventes de plus de 7 jours ne peuvent plus être modifiées.');
        }

        // Vérifier si la commission du mois de la vente a été payée
        if ($this->isCommissionPaidForMonth($franchise, $vente->date_vente)) {
            return redirect()->back()
                ->with('error', 'Cette vente ne peut plus être modifiée car la commission du mois a déjà été payée.');
        }

        $vente->load(['details.produit']);
        $produits = Produit::where('actif', true)->orderBy('nom')->get();

        return view('franchise.ventes.edit', compact('vente', 'franchise', 'produits'));
    }

    public function update(Request $request, Vente $vente)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise || $vente->franchise_id !== $franchise->id) {
            abort(403, 'Accès non autorisé.');
        }

        if ($vente->date_vente->diffInDays(now()) > 7) {
            return redirect()->back()
                ->with('error', 'Les ventes de plus de 7 jours ne peuvent plus être modifiées.');
        }

        // Vérifier si la commission du mois de la vente a été payée
        if ($this->isCommissionPaidForMonth($franchise, $vente->date_vente)) {
            return redirect()->back()
                ->with('error', 'Cette vente ne peut plus être modifiée car la commission du mois a déjà été payée.');
        }

        $request->validate([
            'date_vente' => 'required|date|before_or_equal:today',
            'client_nom' => 'nullable|string|max:255',
            'client_telephone' => 'nullable|string|max:20',
            'mode_paiement' => 'required|in:especes,carte,cheque,virement',
            'produits' => 'required|array|min:1',
            'produits.*.id' => 'required|exists:produits,id',
            'produits.*.quantite' => 'required|integer|min:1',
            'produits.*.prix_vente' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Supprimer tous les détails existants
            $vente->details()->delete();

            // Mettre à jour les informations de base
            $vente->update([
                'date_vente' => $request->date_vente,
                'client_nom' => $request->client_nom,
                'client_telephone' => $request->client_telephone,
                'mode_paiement' => $request->mode_paiement,
                'notes' => $request->notes,
            ]);

            $montantTotal = 0;

            // Recréer les détails
            foreach ($request->produits as $item) {
                $produit = Produit::findOrFail($item['id']);
                $prixTotal = $item['prix_vente'] * $item['quantite'];
                
                VenteDetail::create([
                    'vente_id' => $vente->id,
                    'produit_id' => $item['id'],
                    'quantite' => $item['quantite'],
                    'prix_unitaire' => $item['prix_vente'],
                    'prix_total' => $prixTotal,
                ]);

                $montantTotal += $prixTotal;
            }

            $vente->update(['montant_total' => $montantTotal]);

            DB::commit();

            return redirect()->route('franchise.ventes.show', $vente)
                ->with('success', 'Vente modifiée avec succès.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la modification de la vente: ' . $e->getMessage());
        }
    }

    public function destroy(Vente $vente)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise || $vente->franchise_id !== $franchise->id) {
            abort(403, 'Accès non autorisé.');
        }

        if ($vente->date_vente->diffInDays(now()) > 7) {
            return redirect()->back()
                ->with('error', 'Les ventes de plus de 7 jours ne peuvent plus être supprimées.');
        }

        // Vérifier si la commission du mois de la vente a été payée
        if ($this->isCommissionPaidForMonth($franchise, $vente->date_vente)) {
            return redirect()->back()
                ->with('error', 'Cette vente ne peut plus être supprimée car la commission du mois a déjà été payée.');
        }

        try {
            DB::beginTransaction();

            // Supprimer explicitement tous les détails de la vente pour libérer le stock
            $vente->details()->delete();
            
            // Supprimer la vente
            $vente->delete();

            DB::commit();

            return redirect()->route('franchise.ventes.index')
                ->with('success', 'Vente supprimée avec succès. Le stock a été automatiquement mis à jour.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression de la vente: ' . $e->getMessage());
        }
    }

    public function rapport(Request $request)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        $dateDebut = $request->get('date_debut', now()->startOfMonth()->format('Y-m-d'));
        $dateFin = $request->get('date_fin', now()->format('Y-m-d'));

        $ventes = Vente::with(['details.produit'])
            ->where('franchise_id', $franchise->id)
            ->whereBetween('date_vente', [$dateDebut, $dateFin])
            ->orderBy('date_vente', 'desc')
            ->get();

        $stats = [
            'total_ventes' => $ventes->count(),
            'chiffre_affaires' => $ventes->sum('montant_total'),
            'panier_moyen' => $ventes->count() > 0 ? $ventes->sum('montant_total') / $ventes->count() : 0,
            'top_produits' => $this->getTopProduits($franchise, $dateDebut, $dateFin),
            'ventes_par_jour' => $this->getVentesParJour($franchise, $dateDebut, $dateFin),
            'repartition_paiements' => $this->getRepartitionPaiements($franchise, $dateDebut, $dateFin),
        ];

        return view('franchise.ventes.rapport', compact('ventes', 'stats', 'franchise', 'dateDebut', 'dateFin'));
    }

    private function getVenteStats($franchise, $request)
    {
        $aujourdhui = now()->startOfDay();
        $debutMois = now()->startOfMonth();
        $finMois = now()->endOfMonth();

        $baseQuery = Vente::where('franchise_id', $franchise->id);

        if ($request->filled('date_debut')) {
            $debutPeriode = Carbon::parse($request->date_debut);
            $finPeriode = $request->filled('date_fin') ? Carbon::parse($request->date_fin) : now();
        } else {
            $debutPeriode = $debutMois;
            $finPeriode = $finMois;
        }

        return [
            'ventes_jour' => (clone $baseQuery)->whereDate('date_vente', $aujourdhui)->count(),
            'ca_jour' => (clone $baseQuery)->whereDate('date_vente', $aujourdhui)->sum('montant_total'),
            'ventes_mois' => (clone $baseQuery)->whereBetween('date_vente', [$debutMois, $finMois])->count(),
            'ca_mois' => (clone $baseQuery)->whereBetween('date_vente', [$debutMois, $finMois])->sum('montant_total'),
            'ventes_periode' => (clone $baseQuery)->whereBetween('date_vente', [$debutPeriode, $finPeriode])->count(),
            'ca_periode' => (clone $baseQuery)->whereBetween('date_vente', [$debutPeriode, $finPeriode])->sum('montant_total'),
            'panier_moyen' => $this->getPanierMoyen($franchise, $debutPeriode, $finPeriode),
            'commission_mois' => ((clone $baseQuery)->whereBetween('date_vente', [$debutMois, $finMois])->sum('montant_total') * 0.04),
        ];
    }

    private function getPanierMoyen($franchise, $dateDebut, $dateFin)
    {
        $stats = Vente::where('franchise_id', $franchise->id)
            ->whereBetween('date_vente', [$dateDebut, $dateFin])
            ->selectRaw('COUNT(*) as count, SUM(montant_total) as total')
            ->first();

        return $stats->count > 0 ? $stats->total / $stats->count : 0;
    }

    private function getTopProduits($franchise, $dateDebut, $dateFin)
    {
        return VenteDetail::join('ventes', 'vente_details.vente_id', '=', 'ventes.id')
            ->join('produits', 'vente_details.produit_id', '=', 'produits.id')
            ->where('ventes.franchise_id', $franchise->id)
            ->whereBetween('ventes.date_vente', [$dateDebut, $dateFin])
            ->groupBy('produits.id', 'produits.nom')
            ->selectRaw('produits.nom, SUM(vente_details.quantite) as total_quantite, SUM(vente_details.prix_total) as total_ca')
            ->orderByDesc('total_quantite')
            ->limit(10)
            ->get();
    }

    private function getVentesParJour($franchise, $dateDebut, $dateFin)
    {
        return Vente::where('franchise_id', $franchise->id)
            ->whereBetween('date_vente', [$dateDebut, $dateFin])
            ->groupBy(DB::raw('DATE(date_vente)'))
            ->selectRaw('DATE(date_vente) as date, COUNT(*) as nombre_ventes, SUM(montant_total) as chiffre_affaires')
            ->orderBy('date')
            ->get();
    }

    private function getRepartitionPaiements($franchise, $dateDebut, $dateFin)
    {
        return Vente::where('franchise_id', $franchise->id)
            ->whereBetween('date_vente', [$dateDebut, $dateFin])
            ->groupBy('mode_paiement')
            ->selectRaw('mode_paiement, COUNT(*) as nombre, SUM(montant_total) as montant')
            ->get();
    }

    public function genererRapportMensuel(Request $request)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        // Par défaut, le mois actuel
        $mois = $request->get('mois', now()->month);
        $annee = $request->get('annee', now()->year);
        
        $dateDebut = Carbon::create($annee, $mois, 1)->startOfMonth();
        $dateFin = Carbon::create($annee, $mois, 1)->endOfMonth();

        // Récupérer toutes les ventes du mois
        $ventes = Vente::with(['details.produit'])
            ->where('franchise_id', $franchise->id)
            ->whereBetween('date_vente', [$dateDebut, $dateFin])
            ->orderBy('date_vente', 'desc')
            ->get();

        // Calculer les statistiques
        $stats = [
            'total_ventes' => $ventes->count(),
            'chiffre_affaires' => $ventes->sum('montant_total'),
            'panier_moyen' => $ventes->count() > 0 ? $ventes->avg('montant_total') : 0,
            'commission_due' => ($ventes->sum('montant_total') * 0.04), // 4% de commission
        ];

        // Top des produits
        $topProduits = $this->getTopProduits($franchise, $dateDebut, $dateFin);
        
        // Ventes par jour
        $ventesParJour = $this->getVentesParJour($franchise, $dateDebut, $dateFin);
        
        // Répartition des paiements
        $repartitionPaiements = $this->getRepartitionPaiements($franchise, $dateDebut, $dateFin);

        $data = [
            'franchise' => $franchise,
            'periode' => [
                'mois' => $mois,
                'annee' => $annee,
                'debut' => $dateDebut,
                'fin' => $dateFin,
                'libelle' => Carbon::create($annee, $mois, 1)->format('F Y')
            ],
            'ventes' => $ventes,
            'stats' => $stats,
            'topProduits' => $topProduits,
            'ventesParJour' => $ventesParJour,
            'repartitionPaiements' => $repartitionPaiements,
        ];

        $pdf = Pdf::loadView('franchise.ventes.rapport-mensuel', $data);
        $pdf->setPaper('A4', 'portrait');
        
        $nomFichier = "rapport-ventes-{$franchise->nom_entreprise}-{$annee}-{$mois}.pdf";
        
        return $pdf->download($nomFichier);
    }

    /**
     * Vérifie si la commission pour un mois donné a été payée
     */
    private function isCommissionPaidForMonth($franchise, $dateVente)
    {
        $mois = $dateVente->month;
        $annee = $dateVente->year;

        $facture = \App\Models\Facture::where('franchise_id', $franchise->id)
            ->where('type', 'redevance')
            ->where('mois', $mois)
            ->where('annee', $annee)
            ->where('statut', 'payee')
            ->first();

        return $facture !== null;
    }
}