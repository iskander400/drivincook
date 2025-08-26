<?php

namespace App\Http\Controllers\Franchise;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SupportController extends Controller
{
    public function index(Request $request)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        $query = Ticket::where('franchise_id', $franchise->id);

        // Filtres
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('priorite')) {
            $query->where('priorite', $request->priorite);
        }

        if ($request->filled('categorie')) {
            $query->where('categorie', $request->categorie);
        }

        $tickets = $query->orderBy('created_at', 'desc')->paginate(15);

        // Statistiques
        $stats = [
            'total_tickets' => Ticket::where('franchise_id', $franchise->id)->count(),
            'tickets_ouverts' => Ticket::where('franchise_id', $franchise->id)->where('statut', 'ouvert')->count(),
            'tickets_en_cours' => Ticket::where('franchise_id', $franchise->id)->where('statut', 'en_cours')->count(),
            'tickets_fermes' => Ticket::where('franchise_id', $franchise->id)->where('statut', 'ferme')->count(),
        ];

        return view('franchise.support.index', compact('tickets', 'stats', 'franchise'));
    }

    public function create()
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        return view('franchise.support.create', compact('franchise'));
    }

    public function store(Request $request)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        $request->validate([
            'titre' => 'required|string|max:255',
            'categorie' => 'required|in:technique,facturation,commande,stock,camion,autre',
            'priorite' => 'required|in:basse,normale,haute,urgente',
            'description' => 'required|string',
            'pieces_jointes.*' => 'nullable|file|max:10240', // 10MB max
        ]);

        $ticket = new Ticket();
        $ticket->franchise_id = $franchise->id;
        $ticket->user_id = auth()->id();
        $ticket->numero_ticket = $this->generateNumeroTicket();
        $ticket->titre = $request->titre;
        $ticket->categorie = $request->categorie;
        $ticket->priorite = $request->priorite;
        $ticket->description = $request->description;
        $ticket->statut = 'ouvert';
        $ticket->save();

        // Gestion des pièces jointes
        if ($request->hasFile('pieces_jointes')) {
            $piecesJointes = [];
            foreach ($request->file('pieces_jointes') as $file) {
                $path = $file->store('tickets/' . $ticket->id, 'public');
                $piecesJointes[] = [
                    'nom' => $file->getClientOriginalName(),
                    'path' => $path,
                    'taille' => $file->getSize(),
                ];
            }
            $ticket->update(['pieces_jointes' => json_encode($piecesJointes)]);
        }

        return redirect()->route('franchise.support.show', $ticket)
                        ->with('success', 'Ticket créé avec succès. Numéro : ' . $ticket->numero_ticket);
    }

    public function show(Ticket $ticket)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise || $ticket->franchise_id !== $franchise->id) {
            abort(403, 'Accès non autorisé.');
        }

        $ticket->load(['reponses' => function($query) {
            $query->orderBy('created_at', 'asc');
        }]);

        return view('franchise.support.show', compact('ticket', 'franchise'));
    }

    public function addResponse(Request $request, Ticket $ticket)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise || $ticket->franchise_id !== $franchise->id) {
            abort(403, 'Accès non autorisé.');
        }

        $request->validate([
            'message' => 'required|string',
            'pieces_jointes.*' => 'nullable|file|max:10240',
        ]);

        $reponse = new \App\Models\ReponseTicket();
        $reponse->ticket_id = $ticket->id;
        $reponse->user_id = auth()->id();
        $reponse->message = $request->message;
        $reponse->save();

        // Gestion des pièces jointes
        if ($request->hasFile('pieces_jointes')) {
            $piecesJointes = [];
            foreach ($request->file('pieces_jointes') as $file) {
                $path = $file->store('tickets/' . $ticket->id . '/reponses/' . $reponse->id, 'public');
                $piecesJointes[] = [
                    'nom' => $file->getClientOriginalName(),
                    'path' => $path,
                    'taille' => $file->getSize(),
                ];
            }
            $reponse->update(['pieces_jointes' => json_encode($piecesJointes)]);
        }

        // Rouvrir le ticket s'il était fermé
        if ($ticket->statut === 'ferme') {
            $ticket->update(['statut' => 'ouvert']);
        }

        return redirect()->back()->with('success', 'Réponse ajoutée avec succès.');
    }

    public function close(Ticket $ticket)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise || $ticket->franchise_id !== $franchise->id) {
            abort(403, 'Accès non autorisé.');
        }

        $ticket->update([
            'statut' => 'ferme',
            'date_fermeture' => now(),
        ]);

        return redirect()->back()->with('success', 'Ticket fermé avec succès.');
    }

    public function faq()
    {
        $faq = [
            'generale' => [
                'titre' => 'Questions générales',
                'questions' => [
                    [
                        'question' => 'Comment créer ma première vente ?',
                        'reponse' => 'Rendez-vous dans la section "Mes Ventes" puis cliquez sur "Nouvelle vente". Sélectionnez vos produits, renseignez les informations client et validez.',
                    ],
                    [
                        'question' => 'Comment consulter mes factures ?',
                        'reponse' => 'Allez dans "Mes Factures" pour voir toutes vos factures. Vous pouvez les filtrer par statut et les télécharger en PDF.',
                    ],
                ],
            ],
            'technique' => [
                'titre' => 'Support technique',
                'questions' => [
                    [
                        'question' => 'Je n\'arrive pas à me connecter',
                        'reponse' => 'Vérifiez vos identifiants. Si le problème persiste, utilisez "Mot de passe oublié" ou contactez le support.',
                    ],
                    [
                        'question' => 'Comment sauvegarder mes données ?',
                        'reponse' => 'Vos données sont automatiquement sauvegardées. Vous pouvez exporter vos informations depuis "Mon Profil".',
                    ],
                ],
            ],
            'facturation' => [
                'titre' => 'Facturation',
                'questions' => [
                    [
                        'question' => 'Comment payer ma commission ?',
                        'reponse' => 'Rendez-vous dans "Mes Ventes", la commission due s\'affiche. Cliquez sur "Payer Commission" pour procéder au paiement sécurisé.',
                    ],
                    [
                        'question' => 'Quand est prélevée la commission ?',
                        'reponse' => 'La commission de 4% est calculée sur le CA mensuel et doit être payée avant la fin du mois.',
                    ],
                ],
            ],
        ];

        return view('franchise.support.faq', compact('faq'));
    }

    public function contact()
    {
        return view('franchise.support.contact');
    }

    private function generateNumeroTicket()
    {
        $date = now()->format('Ymd');
        $lastTicket = Ticket::whereDate('created_at', now())->orderBy('id', 'desc')->first();
        $nextNumber = $lastTicket ? (int)substr($lastTicket->numero_ticket, -4) + 1 : 1;
        return 'T' . $date . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
}