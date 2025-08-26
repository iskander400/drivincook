<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\CommandeClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    // Le middleware auth:client est appliqué via les routes

    public function index()
    {
        $client = Auth::guard('client')->user();
        
        // Statistiques du client
        $stats = [
            'total_commandes' => CommandeClient::where('client_id', $client->id)->count(),
            'commandes_mois' => CommandeClient::where('client_id', $client->id)
                                              ->whereMonth('created_at', now()->month)
                                              ->count(),
            'montant_total' => CommandeClient::where('client_id', $client->id)
                                            ->where('statut', 'livree')
                                            ->sum('montant_total'),
            'points_fidelite' => $client->points_fidelite
        ];

        // Dernières commandes
        $dernieresCommandes = CommandeClient::where('client_id', $client->id)
                                           ->with(['camion.franchise'])
                                           ->orderBy('created_at', 'desc')
                                           ->limit(5)
                                           ->get();

        // Carte de fidélité (créer si n'existe pas)
        $carteFidelite = $client->getOuCreerCarteFidelite();

        return view('client.dashboard', compact('client', 'stats', 'dernieresCommandes', 'carteFidelite'));
    }

    public function commandes()
    {
        $client = Auth::guard('client')->user();
        
        $commandes = CommandeClient::where('client_id', $client->id)
                                  ->with(['camion.franchise', 'items.plat'])
                                  ->orderBy('created_at', 'desc')
                                  ->paginate(10);

        return view('client.commandes', compact('commandes'));
    }

    public function commandeDetail(CommandeClient $commandeClient)
    {
        $client = Auth::guard('client')->user();
        
        // Vérifier que la commande appartient bien au client connecté
        if ($commandeClient->client_id !== $client->id) {
            abort(404);
        }
        
        // Charger les relations nécessaires
        $commandeClient->load(['items.plat', 'camion.franchise']);
        
        return view('client.commande-detail', compact('commandeClient'));
    }

    public function profil()
    {
        $client = Auth::guard('client')->user();
        
        // Statistiques pour le profil
        $stats = [
            'total_commandes' => CommandeClient::where('client_id', $client->id)->count(),
            'montant_total' => CommandeClient::where('client_id', $client->id)
                                            ->where('statut', 'livree')
                                            ->sum('montant_final'),
            'points_fidelite' => $client->carteFidelite->points_disponibles ?? 0,
            'derniere_commande' => CommandeClient::where('client_id', $client->id)
                                                ->latest()
                                                ->first()
                                                ?->created_at
                                                ?->format('d/m/Y') ?? 'Jamais'
        ];
        
        return view('client.profil', compact('client', 'stats'));
    }

    public function updateProfil(Request $request)
    {
        $client = Auth::guard('client')->user();
        
        $validated = $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'genre' => 'nullable|in:homme,femme,autre',
            'adresse' => 'nullable|string',
            'ville' => 'nullable|string|max:255',
            'code_postal' => 'nullable|string|max:10',
            'pays' => 'nullable|string|max:255',
            'langue_preference' => 'nullable|in:fr,en,es',
            'newsletter_subscribe' => 'boolean',
        ]);

        // Exclure email et date_naissance des champs modifiables
        unset($validated['email'], $validated['date_naissance']);

        $client->update($validated);

        return back()->with('success', 'Profil mis à jour avec succès !');
    }

    public function fidelite()
    {
        $client = Auth::guard('client')->user();
        $carteFidelite = $client->getOuCreerCarteFidelite();
        
        // Historique des transactions avec points
        $historiqueTransactions = CommandeClient::where('client_id', $client->id)
                                               ->where('points_fidelite_gagnes', '>', 0)
                                               ->orderBy('created_at', 'desc')
                                               ->limit(10)
                                               ->get();
        
        return view('client.fidelite', compact('client', 'carteFidelite', 'historiqueTransactions'));
    }

    public function updatePassword(Request $request)
    {
        $client = Auth::guard('client')->user();
        
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, $client->password)) {
            return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.']);
        }

        $client->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Mot de passe mis à jour avec succès !');
    }

    public function updatePreferences(Request $request)
    {
        $client = Auth::guard('client')->user();
        
        $validated = $request->validate([
            'newsletter_subscribe' => 'boolean',
            'notifications_push' => 'boolean',
            'langue_preference' => 'required|in:fr,en,es',
        ]);

        $client->update($validated);

        return back()->with('success', 'Préférences mises à jour avec succès !');
    }

    public function deleteAccount(Request $request)
    {
        $client = Auth::guard('client')->user();
        
        // Supprimer les commandes liées (optionnel - vous pouvez garder l'historique)
        // CommandeClient::where('client_id', $client->id)->delete();
        
        // Supprimer la carte de fidélité
        if ($client->carteFidelite) {
            $client->carteFidelite->delete();
        }
        
        // Déconnecter l'utilisateur
        Auth::guard('client')->logout();
        
        // Supprimer le compte
        $client->delete();
        
        return redirect()->route('front.home')->with('success', 'Votre compte a été supprimé avec succès.');
    }

    public function supprimerCommande(CommandeClient $commandeClient)
    {
        $client = Auth::guard('client')->user();
        
        // Vérifier que la commande appartient au client
        if ($commandeClient->client_id !== $client->id) {
            abort(404);
        }
        
        // Vérifier si la commande peut être supprimée
        if (!$commandeClient->peutEtreSupprimee()) {
            return back()->with('error', 'Cette commande ne peut plus être supprimée car elle a déjà été confirmée par le franchisé.');
        }
        
        // Supprimer les items d'abord
        $commandeClient->items()->delete();
        
        // Supprimer la commande
        $commandeClient->delete();
        
        return redirect()->route('client.commandes')
                        ->with('success', 'Votre commande a été supprimée avec succès.');
    }

    public function annulerCommande(CommandeClient $commandeClient)
    {
        $client = Auth::guard('client')->user();
        
        // Vérifier que la commande appartient au client
        if ($commandeClient->client_id !== $client->id) {
            abort(404);
        }
        
        // Vérifier si la commande peut être annulée
        if (!$commandeClient->peutEtreAnnulee()) {
            return back()->with('error', 'Cette commande ne peut plus être annulée.');
        }
        
        // Changer le statut à annulée
        $commandeClient->update(['statut' => 'annulee']);
        
        return back()->with('success', 'Votre commande a été annulée avec succès.');
    }
}