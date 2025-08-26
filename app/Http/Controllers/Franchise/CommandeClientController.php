<?php

namespace App\Http\Controllers\Franchise;

use App\Http\Controllers\Controller;
use App\Models\CommandeClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommandeClientController extends Controller
{
    public function index(Request $request)
    {
        $franchise = Auth::user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('franchise.dashboard')->with('error', 'Aucune franchise associée à votre compte.');
        }

        // Récupérer les commandes des camions de la franchise
        $query = CommandeClient::whereHas('camion', function($q) use ($franchise) {
            $q->where('franchise_id', $franchise->id);
        })->with(['client', 'camion', 'items.plat']);

        // Filtres
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('date_retrait', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date_retrait', '<=', $request->date_fin);
        }

        if ($request->filled('camion_id')) {
            $query->where('camion_id', $request->camion_id);
        }

        $commandes = $query->orderBy('created_at', 'desc')->paginate(15);

        // Stats pour le tableau de bord
        $stats = [
            'total' => CommandeClient::whereHas('camion', function($q) use ($franchise) {
                $q->where('franchise_id', $franchise->id);
            })->count(),
            'en_attente' => CommandeClient::whereHas('camion', function($q) use ($franchise) {
                $q->where('franchise_id', $franchise->id);
            })->where('statut', 'en_attente')->count(),
            'en_preparation' => CommandeClient::whereHas('camion', function($q) use ($franchise) {
                $q->where('franchise_id', $franchise->id);
            })->where('statut', 'en_preparation')->count(),
            'prete' => CommandeClient::whereHas('camion', function($q) use ($franchise) {
                $q->where('franchise_id', $franchise->id);
            })->where('statut', 'prete')->count(),
            'aujourd_hui' => CommandeClient::whereHas('camion', function($q) use ($franchise) {
                $q->where('franchise_id', $franchise->id);
            })->whereDate('created_at', today())->count(),
        ];

        // Camions de la franchise pour le filtre
        $camions = $franchise->camions()->get();

        return view('franchise.commandes-clients.index', compact('commandes', 'stats', 'camions', 'franchise'));
    }

    public function show(CommandeClient $commandeClient)
    {
        $franchise = Auth::user()->franchise;
        
        // Vérifier que la commande appartient à un camion de la franchise
        if ($commandeClient->camion->franchise_id !== $franchise->id) {
            abort(403, 'Vous n\'avez pas accès à cette commande.');
        }

        $commandeClient->load(['client', 'camion', 'items.plat']);

        return view('franchise.commandes-clients.show', compact('commandeClient', 'franchise'));
    }

    public function updateStatus(Request $request, CommandeClient $commandeClient)
    {
        \Log::info('UpdateStatus called', [
            'user_id' => Auth::id(),
            'commande_id' => $commandeClient->id,
            'requested_status' => $request->statut
        ]);
        
        $franchise = Auth::user()->franchise;
        
        if (!$franchise) {
            \Log::error('No franchise found for user', ['user_id' => Auth::id()]);
            return back()->with('error', 'Aucune franchise associée à votre compte.');
        }
        
        // Vérifier que la commande appartient à un camion de la franchise
        if ($commandeClient->camion->franchise_id !== $franchise->id) {
            \Log::error('Access denied', [
                'franchise_id' => $franchise->id,
                'camion_franchise_id' => $commandeClient->camion->franchise_id
            ]);
            abort(403, 'Vous n\'avez pas accès à cette commande.');
        }

        $request->validate([
            'statut' => 'required|in:en_attente,confirmee,en_preparation,prete,recuperee,annulee',
            'notes_interne' => 'nullable|string|max:500'
        ]);

        $oldStatus = $commandeClient->statut;
        $newStatus = $request->statut;

        // VALIDATION STRICTE DES TRANSITIONS
        if (!$commandeClient->peutChangerVers($newStatus)) {
            $statutsAutorises = $commandeClient->getStatutsSuivantsAutorises();
            $statutsAutorisesText = empty($statutsAutorises) 
                ? 'aucun changement autorisé' 
                : 'transitions autorisées: ' . implode(', ', $statutsAutorises);
            
            \Log::warning('Transition de statut non autorisée', [
                'commande_id' => $commandeClient->id,
                'ancien_statut' => $oldStatus,
                'nouveau_statut' => $newStatus,
                'transitions_autorisees' => $statutsAutorises
            ]);

            return back()->with('error', 
                "Transition de statut non autorisée. Statut actuel: \"{$oldStatus}\", {$statutsAutorisesText}."
            );
        }

        $commandeClient->update([
            'statut' => $newStatus,
            'notes_interne' => $request->notes_interne,
        ]);

        // Attribuer les points de fidélité après chaque changement de statut (si conditions remplies)
        $pointsGagnes = $commandeClient->attribuerPointsFidelite();
        if ($pointsGagnes > 0) {
            \Log::info('Attribution automatique points de fidélité lors changement statut', [
                'commande_id' => $commandeClient->id,
                'ancien_statut' => $oldStatus,
                'nouveau_statut' => $newStatus,
                'points' => $pointsGagnes
            ]);
        }

        // Mettre à jour les timestamps selon le statut
        switch ($newStatus) {
            case 'confirmee':
                if (!$commandeClient->date_confirmation) {
                    $commandeClient->update(['date_confirmation' => now()]);
                }
                break;
            case 'en_preparation':
                if (!$commandeClient->date_preparation) {
                    $commandeClient->update(['date_preparation' => now()]);
                }
                break;
            case 'prete':
                if (!$commandeClient->date_pret) {
                    $commandeClient->update(['date_pret' => now()]);
                }
                break;
            case 'recuperee':
                if (!$commandeClient->date_recuperation) {
                    $commandeClient->update(['date_recuperation' => now()]);
                }
                break;
        }

        return back()->with('success', 'Statut de la commande mis à jour avec succès.');
    }

    public function updatePaymentStatus(Request $request, CommandeClient $commandeClient)
    {
        \Log::info('UpdatePaymentStatus called', [
            'user_id' => Auth::id(),
            'commande_id' => $commandeClient->id,
            'requested_payment_status' => $request->statut_paiement
        ]);
        
        $franchise = Auth::user()->franchise;
        
        if (!$franchise) {
            return back()->with('error', 'Aucune franchise associée à votre compte.');
        }
        
        // Vérifier que la commande appartient à un camion de la franchise
        if ($commandeClient->camion->franchise_id !== $franchise->id) {
            abort(403, 'Vous n\'avez pas accès à cette commande.');
        }

        // Vérifier que c'est une commande en espèces
        if (!$commandeClient->peutMarquerPaye()) {
            return back()->with('error', 'Cette commande ne peut pas être marquée comme payée (mode de paiement incompatible ou déjà payée).');
        }

        $request->validate([
            'statut_paiement' => 'required|in:paye,en_attente'
        ]);

        $oldPaymentStatus = $commandeClient->statut_paiement;
        $newPaymentStatus = $request->statut_paiement;

        // Mettre à jour le statut de paiement
        $commandeClient->update(['statut_paiement' => $newPaymentStatus]);

        // Si marqué comme payé, attribuer les points (si conditions remplies)
        if ($newPaymentStatus === 'paye') {
            $pointsGagnes = $commandeClient->attribuerPointsFidelite();
            if ($pointsGagnes > 0) {
                \Log::info('Points attribués suite marquage paiement', [
                    'commande_id' => $commandeClient->id,
                    'ancien_statut_paiement' => $oldPaymentStatus,
                    'nouveau_statut_paiement' => $newPaymentStatus,
                    'points' => $pointsGagnes
                ]);
            }
        }

        $message = $newPaymentStatus === 'paye' 
            ? 'Commande marquée comme payée avec succès.' 
            : 'Statut de paiement mis à jour.';
            
        return back()->with('success', $message);
    }
}
