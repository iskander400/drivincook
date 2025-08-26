<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Evenement;
use App\Models\InscriptionEvenement;
use App\Models\Camion;
use App\Models\Entrepot;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EvenementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Evenement::with(['camion', 'entrepot', 'createur'])
                          ->orderBy('date_debut', 'desc');

        // Filtres
        if ($request->filled('type')) {
            $query->where('type_evenement', $request->type);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('titre', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('lieu', 'like', '%' . $request->search . '%');
            });
        }

        $evenements = $query->paginate(15);

        $statistiques = [
            'total_evenements' => Evenement::count(),
            'evenements_planifies' => Evenement::where('statut', 'planifie')->count(),
            'evenements_en_cours' => Evenement::where('statut', 'en_cours')->count(),
            'evenements_termines' => Evenement::where('statut', 'termine')->count(),
            'total_inscriptions' => InscriptionEvenement::where('statut_inscription', 'confirmee')->count(),
        ];

        return view('admin.evenements.index', compact('evenements', 'statistiques'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $camions = Camion::where('statut', 'actif')->get();
        $entrepots = Entrepot::all();
        
        return view('admin.evenements.create', compact('camions', 'entrepots'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'type_evenement' => 'required|in:degustation,achat_avantageux,animation',
            'date_debut' => 'required|date|after:now',
            'date_fin' => 'nullable|date|after:date_debut',
            'lieu' => 'nullable|string|max:255',
            'adresse_complete' => 'nullable|string',
            'camion_id' => 'nullable|exists:camions,id',
            'entrepot_id' => 'nullable|exists:entrepots,id',
            'prix' => 'nullable|numeric|min:0',
            'places_disponibles' => 'nullable|integer|min:1',
            'inscription_requise' => 'boolean',
            'inscription_ouverte' => 'boolean',
            'limite_inscription' => 'nullable|date|before:date_debut',
            'produits_concernes' => 'nullable|array',
            'reduction_pourcentage' => 'nullable|numeric|min:0|max:100',
            'reduction_montant' => 'nullable|numeric|min:0',
            'conditions' => 'nullable|string',
            'informations_pratiques' => 'nullable|string',
        ]);

        try {
            $evenement = Evenement::create([
                'titre' => $request->titre,
                'description' => $request->description,
                'type_evenement' => $request->type_evenement,
                'statut' => 'planifie',
                'date_debut' => $request->date_debut,
                'date_fin' => $request->date_fin,
                'lieu' => $request->lieu,
                'adresse_complete' => $request->adresse_complete,
                'camion_id' => $request->camion_id,
                'entrepot_id' => $request->entrepot_id,
                'prix' => $request->prix,
                'places_disponibles' => $request->places_disponibles,
                'inscription_requise' => $request->boolean('inscription_requise'),
                'inscription_ouverte' => $request->boolean('inscription_ouverte'),
                'limite_inscription' => $request->limite_inscription,
                'produits_concernes' => $request->produits_concernes,
                'reduction_pourcentage' => $request->reduction_pourcentage,
                'reduction_montant' => $request->reduction_montant,
                'conditions' => $request->conditions,
                'informations_pratiques' => $request->informations_pratiques,
                'created_by' => Auth::id()
            ]);

            return redirect()->route('admin.evenements.show', $evenement)
                ->with('success', 'Événement créé avec succès.');

        } catch (\Exception $e) {
            Log::error('Erreur création événement : ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de la création de l\'événement.')
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Evenement $evenement)
    {
        $evenement->load(['camion', 'entrepot', 'createur', 'inscriptions.client']);

        $statistiques = [
            'inscriptions_confirmees' => $evenement->inscriptionsConfirmees->count(),
            'inscriptions_en_attente' => $evenement->inscriptions()->where('statut_inscription', 'en_attente')->count(),
            'inscriptions_annulees' => $evenement->inscriptions()->where('statut_inscription', 'annulee')->count(),
            'places_restantes' => $evenement->places_restantes,
        ];

        return view('admin.evenements.show', compact('evenement', 'statistiques'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Evenement $evenement)
    {
        if (!$evenement->peutEtreModifie()) {
            return redirect()->route('admin.evenements.show', $evenement)
                ->with('error', 'Cet événement ne peut plus être modifié.');
        }

        $camions = Camion::where('statut', 'actif')->get();
        $entrepots = Entrepot::all();
        
        return view('admin.evenements.edit', compact('evenement', 'camions', 'entrepots'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Evenement $evenement)
    {
        if (!$evenement->peutEtreModifie()) {
            return redirect()->route('admin.evenements.show', $evenement)
                ->with('error', 'Cet événement ne peut plus être modifié.');
        }

        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'type_evenement' => 'required|in:degustation,achat_avantageux,animation',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after:date_debut',
            'lieu' => 'nullable|string|max:255',
            'adresse_complete' => 'nullable|string',
            'camion_id' => 'nullable|exists:camions,id',
            'entrepot_id' => 'nullable|exists:entrepots,id',
            'prix' => 'nullable|numeric|min:0',
            'places_disponibles' => 'nullable|integer|min:1',
            'inscription_requise' => 'boolean',
            'inscription_ouverte' => 'boolean',
            'limite_inscription' => 'nullable|date|before:date_debut',
            'produits_concernes' => 'nullable|array',
            'reduction_pourcentage' => 'nullable|numeric|min:0|max:100',
            'reduction_montant' => 'nullable|numeric|min:0',
            'conditions' => 'nullable|string',
            'informations_pratiques' => 'nullable|string',
        ]);

        try {
            $evenement->update([
                'titre' => $request->titre,
                'description' => $request->description,
                'type_evenement' => $request->type_evenement,
                'date_debut' => $request->date_debut,
                'date_fin' => $request->date_fin,
                'lieu' => $request->lieu,
                'adresse_complete' => $request->adresse_complete,
                'camion_id' => $request->camion_id,
                'entrepot_id' => $request->entrepot_id,
                'prix' => $request->prix,
                'places_disponibles' => $request->places_disponibles,
                'inscription_requise' => $request->boolean('inscription_requise'),
                'inscription_ouverte' => $request->boolean('inscription_ouverte'),
                'limite_inscription' => $request->limite_inscription,
                'produits_concernes' => $request->produits_concernes,
                'reduction_pourcentage' => $request->reduction_pourcentage,
                'reduction_montant' => $request->reduction_montant,
                'conditions' => $request->conditions,
                'informations_pratiques' => $request->informations_pratiques,
            ]);

            return redirect()->route('admin.evenements.show', $evenement)
                ->with('success', 'Événement mis à jour avec succès.');

        } catch (\Exception $e) {
            Log::error('Erreur mise à jour événement : ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de la mise à jour de l\'événement.')
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Evenement $evenement)
    {
        if (!$evenement->peutEtreModifie()) {
            return back()->with('error', 'Cet événement ne peut pas être supprimé.');
        }

        try {
            $evenement->delete();
            
            return redirect()->route('admin.evenements.index')
                ->with('success', 'Événement supprimé avec succès.');

        } catch (\Exception $e) {
            Log::error('Erreur suppression événement : ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de la suppression de l\'événement.');
        }
    }

    /**
     * Changer le statut d'un événement
     */
    public function changerStatut(Request $request, Evenement $evenement)
    {
        $request->validate([
            'statut' => 'required|in:planifie,en_cours,termine,annule'
        ]);

        try {
            $evenement->update(['statut' => $request->statut]);

            return back()->with('success', 'Statut de l\'événement mis à jour.');

        } catch (\Exception $e) {
            Log::error('Erreur changement statut événement : ' . $e->getMessage());
            return back()->with('error', 'Erreur lors du changement de statut.');
        }
    }

    /**
     * Envoyer une notification pour un événement
     */
    public function envoyerNotification(Evenement $evenement)
    {
        try {
            // Récupérer les clients qui peuvent être intéressés
            $clients = Client::where('newsletter_subscribe', true)
                            ->where('compte_actif', true)
                            ->get();

            Log::info("Début envoi notification événement", [
                'evenement_id' => $evenement->id,
                'destinataires' => $clients->count()
            ]);

            $emailsEnvoyes = 0;

            foreach ($clients as $client) {
                try {
                    Log::info("Envoi email événement à {$client->email}");
                    $this->envoyerEmailEvenement($evenement, $client);
                    $emailsEnvoyes++;
                    Log::info("Email événement envoyé avec succès à {$client->email}");
                } catch (\Exception $e) {
                    Log::warning("Erreur envoi email événement à {$client->email}: " . $e->getMessage());
                }
            }

            $evenement->marquerNotificationEnvoyee();

            Log::info("Notification événement terminée", [
                'evenement_id' => $evenement->id,
                'envoyes' => $emailsEnvoyes,
                'erreurs' => $clients->count() - $emailsEnvoyes
            ]);

            return back()->with('success', "Notification envoyée à {$emailsEnvoyes} clients.");

        } catch (\Exception $e) {
            Log::error('Erreur envoi notification événement : ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de l\'envoi des notifications.');
        }
    }

    /**
     * Envoyer un rappel aux inscrits
     */
    public function envoyerRappel(Evenement $evenement)
    {
        try {
            $inscriptions = $evenement->inscriptionsConfirmees()
                                     ->with('client')
                                     ->where('notification_rappel_envoye', false)
                                     ->get();

            $rappelsEnvoyes = 0;

            foreach ($inscriptions as $inscription) {
                try {
                    $this->envoyerEmailRappel($evenement, $inscription);
                    $inscription->marquerRappelEnvoye();
                    $rappelsEnvoyes++;
                } catch (\Exception $e) {
                    Log::warning("Erreur envoi rappel à {$inscription->client->email}: " . $e->getMessage());
                }
            }

            $evenement->marquerRappelEnvoye();

            return back()->with('success', "Rappel envoyé à {$rappelsEnvoyes} participants inscrits.");

        } catch (\Exception $e) {
            Log::error('Erreur envoi rappel événement : ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de l\'envoi des rappels.');
        }
    }

    /**
     * Méthodes privées pour l'envoi d'emails
     */
    private function envoyerEmailEvenement(Evenement $evenement, Client $client)
    {
        $sujet = "Nouvel événement DRIV'N COOK : " . $evenement->titre;
        
        Log::info("Génération contenu email événement", [
            'evenement_id' => $evenement->id,
            'client_email' => $client->email
        ]);
        
        $contenu = $this->genererContenuEmailEvenement($evenement, $client);

        Log::info("Envoi email événement", [
            'sujet' => $sujet,
            'destinataire' => $client->email
        ]);

        Mail::html($contenu, function ($message) use ($sujet, $client) {
            $message->to($client->email)
                    ->subject($sujet)
                    ->from(config('mail.from.address'), config('mail.from.name'));
        });
        
        Log::info("Email événement envoyé par Mail::html", [
            'destinataire' => $client->email
        ]);
    }

    private function envoyerEmailRappel(Evenement $evenement, InscriptionEvenement $inscription)
    {
        $sujet = "Rappel : " . $evenement->titre . " - " . $evenement->date_debut->format('d/m/Y');
        
        $contenu = $this->genererContenuEmailRappel($evenement, $inscription);

        Mail::html($contenu, function ($message) use ($sujet, $inscription) {
            $message->to($inscription->client->email)
                    ->subject($sujet)
                    ->from(config('mail.from.address'), config('mail.from.name'));
        });
    }

    private function genererContenuEmailEvenement(Evenement $evenement, Client $client)
    {
        return view('emails.evenement-notification', compact('evenement', 'client'))->render();
    }

    private function genererContenuEmailRappel(Evenement $evenement, InscriptionEvenement $inscription)
    {
        return view('emails.evenement-rappel', compact('evenement', 'inscription'))->render();
    }
}
