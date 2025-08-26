<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use App\Models\NewsletterEnvoi;
use App\Services\NewsletterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NewsletterController extends Controller
{
    protected $newsletterService;

    public function __construct(NewsletterService $newsletterService)
    {
        $this->newsletterService = $newsletterService;
    }

    public function index()
    {
        $newsletters = Newsletter::with('envois')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $statistiques = [
            'total_newsletters' => Newsletter::count(),
            'newsletters_envoyees' => Newsletter::where('statut', 'envoyee')->count(),
            'newsletters_plannifiees' => Newsletter::where('statut', 'plannifiee')->count(),
            'total_envois' => NewsletterEnvoi::count(),
            'envois_reussis' => NewsletterEnvoi::where('statut_envoi', 'envoye')->count(),
            'taux_ouverture_moyen' => NewsletterEnvoi::whereNotNull('date_ouverture')->count() * 100 / max(1, NewsletterEnvoi::count())
        ];

        return view('admin.newsletters.index', compact('newsletters', 'statistiques'));
    }

    public function show(Newsletter $newsletter)
    {
        $newsletter->load(['envois.client']);
        
        $statistiques = [
            'total_envoyes' => $newsletter->envois->count(),
            'total_ouverts' => $newsletter->envois->whereNotNull('date_ouverture')->count(),
            'total_cliques' => $newsletter->envois->whereNotNull('date_clic')->count(),
            'total_desabonnes' => $newsletter->envois->whereNotNull('date_desabonnement')->count(),
            'taux_ouverture' => $newsletter->taux_ouverture,
            'taux_clic' => $newsletter->taux_clic
        ];

        return view('admin.newsletters.show', compact('newsletter', 'statistiques'));
    }

    public function create()
    {
        return view('admin.newsletters.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'sujet' => 'required|string|max:255',
            'type_campagne' => 'required|in:newsletter_mensuelle,promotion,annonce,fidelite',
            'contenu_html' => 'required|string',
            'contenu_text' => 'nullable|string',
            'date_planifiee' => 'nullable|date|after:now'
        ]);

        try {
            $newsletter = Newsletter::create([
                'titre' => $request->titre,
                'sujet' => $request->sujet,
                'contenu_html' => $request->contenu_html,
                'contenu_text' => $request->contenu_text ?: strip_tags($request->contenu_html),
                'type_campagne' => $request->type_campagne,
                'statut' => $request->date_planifiee ? 'plannifiee' : 'brouillon',
                'date_planifiee' => $request->date_planifiee
            ]);

            return redirect()->route('admin.newsletters.show', $newsletter)
                ->with('success', 'Newsletter créée avec succès.');

        } catch (\Exception $e) {
            Log::error('Erreur création newsletter : ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de la création de la newsletter.')
                ->withInput();
        }
    }

    public function edit(Newsletter $newsletter)
    {
        if ($newsletter->statut === 'envoyee') {
            return redirect()->route('admin.newsletters.show', $newsletter)
                ->with('error', 'Impossible de modifier une newsletter déjà envoyée.');
        }

        return view('admin.newsletters.edit', compact('newsletter'));
    }

    public function update(Request $request, Newsletter $newsletter)
    {
        if ($newsletter->statut === 'envoyee') {
            return redirect()->route('admin.newsletters.show', $newsletter)
                ->with('error', 'Impossible de modifier une newsletter déjà envoyée.');
        }

        $request->validate([
            'titre' => 'required|string|max:255',
            'sujet' => 'required|string|max:255',
            'type_campagne' => 'required|in:newsletter_mensuelle,promotion,annonce,fidelite',
            'contenu_html' => 'required|string',
            'contenu_text' => 'nullable|string',
            'date_planifiee' => 'nullable|date|after:now'
        ]);

        try {
            $newsletter->update([
                'titre' => $request->titre,
                'sujet' => $request->sujet,
                'contenu_html' => $request->contenu_html,
                'contenu_text' => $request->contenu_text ?: strip_tags($request->contenu_html),
                'type_campagne' => $request->type_campagne,
                'statut' => $request->date_planifiee ? 'plannifiee' : 'brouillon',
                'date_planifiee' => $request->date_planifiee
            ]);

            return redirect()->route('admin.newsletters.show', $newsletter)
                ->with('success', 'Newsletter mise à jour avec succès.');

        } catch (\Exception $e) {
            Log::error('Erreur mise à jour newsletter : ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de la mise à jour de la newsletter.')
                ->withInput();
        }
    }

    public function envoyerMaintenant(Newsletter $newsletter)
    {
        if ($newsletter->statut === 'envoyee') {
            return redirect()->route('admin.newsletters.show', $newsletter)
                ->with('error', 'Cette newsletter a déjà été envoyée.');
        }

        try {
            $resultats = $this->newsletterService->envoyerNewsletter($newsletter);
            
            return redirect()->route('admin.newsletters.show', $newsletter)
                ->with('success', "Newsletter envoyée avec succès à {$resultats['envoyes']} destinataires.");

        } catch (\Exception $e) {
            Log::error('Erreur envoi newsletter : ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de l\'envoi de la newsletter : ' . $e->getMessage());
        }
    }

    public function envoyerTest(Request $request, Newsletter $newsletter)
    {
        $request->validate([
            'email_test' => 'required|email'
        ]);

        try {
            $this->newsletterService->envoyerTestNewsletter($newsletter, $request->email_test);
            
            return back()->with('success', "Email de test envoyé à {$request->email_test}");

        } catch (\Exception $e) {
            Log::error('Erreur envoi test newsletter : ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de l\'envoi du test : ' . $e->getMessage());
        }
    }

    public function duplicate(Newsletter $newsletter)
    {
        try {
            $nouveauTitre = $newsletter->titre . ' (Copie)';
            $nouveauSujet = $newsletter->sujet . ' (Copie)';

            $copie = Newsletter::create([
                'titre' => $nouveauTitre,
                'sujet' => $nouveauSujet,
                'contenu_html' => $newsletter->contenu_html,
                'contenu_text' => $newsletter->contenu_text,
                'type_campagne' => $newsletter->type_campagne,
                'statut' => 'brouillon'
            ]);

            return redirect()->route('admin.newsletters.edit', $copie)
                ->with('success', 'Newsletter dupliquée avec succès. Vous pouvez maintenant la modifier.');

        } catch (\Exception $e) {
            Log::error('Erreur duplication newsletter : ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de la duplication de la newsletter.');
        }
    }

    public function listeDestinataires()
    {
        $clients = \App\Models\Client::where('newsletter_subscribe', true)
                        ->where('compte_actif', true)
                        ->select('id', 'prenom', 'nom', 'email', 'points_fidelite', 'created_at')
                        ->orderBy('nom', 'asc')
                        ->get();
        
        return response()->json([
            'clients' => $clients,
            'total' => $clients->count()
        ]);
    }

    public function destroy(Newsletter $newsletter)
    {
        if ($newsletter->statut === 'envoyee') {
            return back()->with('error', 'Impossible de supprimer une newsletter déjà envoyée.');
        }

        try {
            $newsletter->delete();
            
            return redirect()->route('admin.newsletters.index')
                ->with('success', 'Newsletter supprimée avec succès.');

        } catch (\Exception $e) {
            Log::error('Erreur suppression newsletter : ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de la suppression de la newsletter.');
        }
    }
}