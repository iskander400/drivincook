<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Evenement;
use App\Models\InscriptionEvenement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class EvenementController extends Controller
{
    /**
     * Afficher la liste des événements publics
     */
    public function index(Request $request)
    {
        $query = Evenement::whereIn('statut', ['planifie', 'en_cours'])
                          ->with(['camion', 'entrepot'])
                          ->orderBy('date_debut', 'asc');

        // Filtres
        if ($request->filled('type')) {
            $query->where('type_evenement', $request->type);
        }

        // Seulement les événements à venir, en cours, ou du jour pas encore terminés
        $query->where(function ($q) {
            $q->where('date_debut', '>', now())
              ->orWhere('statut', 'en_cours')
              ->orWhere(function($subQuery) {
                  // Événements du jour qui ne sont pas encore terminés
                  $subQuery->whereDate('date_debut', '>=', now()->toDateString())
                           ->where(function($dateQuery) {
                               $dateQuery->whereNull('date_fin')
                                        ->orWhere('date_fin', '>', now());
                           });
              });
        });

        $evenements = $query->paginate(12);

        // Statistiques pour le client connecté
        $mesInscriptions = [];
        if (Auth::guard('client')->check()) {
            $mesInscriptions = InscriptionEvenement::where('client_id', Auth::guard('client')->id())
                                                  ->where('statut_inscription', 'confirmee')
                                                  ->pluck('evenement_id')
                                                  ->toArray();
        }

        return view('client.evenements.index', compact('evenements', 'mesInscriptions'));
    }

    /**
     * Afficher le détail d'un événement
     */
    public function show(Evenement $evenement)
    {
        // Vérifier que l'événement est public
        if (in_array($evenement->statut, ['annule'])) {
            abort(404);
        }

        $evenement->load(['camion', 'entrepot', 'inscriptions']);

        $monInscription = null;
        if (Auth::guard('client')->check()) {
            $monInscription = InscriptionEvenement::where('evenement_id', $evenement->id)
                                                 ->where('client_id', Auth::guard('client')->id())
                                                 ->first();
        }

        return view('client.evenements.show', compact('evenement', 'monInscription'));
    }

    /**
     * S'inscrire à un événement
     */
    public function inscrire(Request $request, Evenement $evenement)
    {
        // Vérification de l'authentification
        if (!Auth::guard('client')->check()) {
            return redirect()->route('client.login')
                           ->with('warning', 'Connectez-vous pour vous inscrire à cet événement.');
        }

        // Vérifications de base
        if (!$evenement->inscription_requise) {
            return back()->with('error', 'Cet événement ne nécessite pas d\'inscription.');
        }

        if (!$evenement->peut_s_inscrire) {
            return back()->with('error', 'Les inscriptions sont fermées pour cet événement.');
        }

        $client = Auth::guard('client')->user();

        // Vérifier si déjà inscrit
        $inscriptionExistante = InscriptionEvenement::where('evenement_id', $evenement->id)
                                                   ->where('client_id', $client->id)
                                                   ->first();

        if ($inscriptionExistante) {
            return back()->with('warning', 'Vous êtes déjà inscrit à cet événement.');
        }

        // Validation des données
        $request->validate([
            'nombre_personnes' => 'required|integer|min:1|max:10',
            'commentaires' => 'nullable|string|max:500',
            'besoins_particuliers' => 'nullable|string|max:500'
        ]);

        // Vérifier la disponibilité des places
        if ($evenement->places_disponibles) {
            $placesOccupees = $evenement->inscriptions_count + $request->nombre_personnes;
            if ($placesOccupees > $evenement->places_disponibles) {
                $placesRestantes = max(0, $evenement->places_disponibles - $evenement->inscriptions_count);
                return back()->with('error', "Il ne reste que {$placesRestantes} place(s) disponible(s).");
            }
        }

        try {
            // Créer l'inscription
            $inscription = InscriptionEvenement::create([
                'evenement_id' => $evenement->id,
                'client_id' => $client->id,
                'statut_inscription' => 'confirmee',
                'nombre_personnes' => $request->nombre_personnes,
                'commentaires' => $request->commentaires,
                'besoins_particuliers' => $request->besoins_particuliers,
                'date_inscription' => now()
            ]);

            // Mettre à jour le compteur
            $evenement->incrementerInscriptions();

            return back()->with('success', 'Votre inscription a été confirmée avec succès !');

        } catch (\Exception $e) {
            Log::error('Erreur inscription événement : ' . $e->getMessage());
            return back()->with('error', 'Une erreur s\'est produite lors de votre inscription.');
        }
    }

    /**
     * Annuler son inscription à un événement
     */
    public function annulerInscription(Request $request, Evenement $evenement)
    {
        if (!Auth::guard('client')->check()) {
            return redirect()->route('client.login');
        }

        $client = Auth::guard('client')->user();
        $inscription = InscriptionEvenement::where('evenement_id', $evenement->id)
                                          ->where('client_id', $client->id)
                                          ->where('statut_inscription', 'confirmee')
                                          ->first();

        if (!$inscription) {
            return back()->with('error', 'Aucune inscription trouvée pour cet événement.');
        }

        // Vérifier si l'annulation est encore possible (ex: pas moins de 24h avant l'événement)
        if ($evenement->date_debut->diffInHours(now()) < 24) {
            return back()->with('error', 'Il n\'est plus possible d\'annuler votre inscription (moins de 24h avant l\'événement).');
        }

        try {
            $inscription->annuler($request->raison_annulation);
            
            return back()->with('success', 'Votre inscription a été annulée.');

        } catch (\Exception $e) {
            Log::error('Erreur annulation inscription : ' . $e->getMessage());
            return back()->with('error', 'Une erreur s\'est produite lors de l\'annulation.');
        }
    }

    /**
     * Mes inscriptions dans l'espace client
     */
    public function mesInscriptions()
    {
        if (!Auth::guard('client')->check()) {
            return redirect()->route('client.login');
        }

        $client = Auth::guard('client')->user();
        
        $inscriptions = InscriptionEvenement::with('evenement')
                                           ->where('client_id', $client->id)
                                           ->orderBy('date_inscription', 'desc')
                                           ->paginate(10);

        return view('client.evenements.mes-inscriptions', compact('inscriptions'));
    }
}
