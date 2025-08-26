<?php

namespace App\Http\Controllers;

use App\Services\NewsletterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class NewsletterController extends Controller
{
    protected $newsletterService;

    public function __construct(NewsletterService $newsletterService)
    {
        $this->newsletterService = $newsletterService;
    }

    /**
     * Tracking pixel pour marquer l'ouverture des emails
     */
    public function trackOuverture($token)
    {
        $this->newsletterService->marquerOuverture($token);
        
        // Retourner un pixel transparent 1x1
        $pixel = base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');
        
        return Response::make($pixel, 200)
            ->header('Content-Type', 'image/gif')
            ->header('Content-Length', strlen($pixel))
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Page de désabonnement
     */
    public function desabonnement($token)
    {
        $client = $this->newsletterService->desabonnerClient($token);
        
        if ($client) {
            return view('newsletter.desabonnement-success', compact('client'));
        } else {
            return view('newsletter.desabonnement-error');
        }
    }

    /**
     * Formulaire de désabonnement
     */
    public function showDesabonnement($token)
    {
        $envoi = \App\Models\NewsletterEnvoi::where('token_desabonnement', $token)->first();
        
        if (!$envoi) {
            return view('newsletter.desabonnement-error');
        }

        return view('newsletter.desabonnement-form', [
            'token' => $token,
            'client' => $envoi->client
        ]);
    }

    /**
     * Traitement du désabonnement
     */
    public function processDesabonnement(Request $request, $token)
    {
        $client = $this->newsletterService->desabonnerClient($token);
        
        if ($client) {
            return redirect()->route('newsletter.desabonnement.success')
                           ->with('client', $client);
        } else {
            return redirect()->route('newsletter.desabonnement.error');
        }
    }

    /**
     * Page de succès de désabonnement
     */
    public function desabonnementSuccess()
    {
        return view('newsletter.desabonnement-success');
    }

    /**
     * Page d'erreur de désabonnement
     */
    public function desabonnementError()
    {
        return view('newsletter.desabonnement-error');
    }
}