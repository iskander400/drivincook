<?php

namespace App\Http\Controllers\Franchise;

use App\Http\Controllers\Controller;
use App\Models\Facture;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\StripeClient;

class PaiementController extends Controller
{
    public function __construct()
    {
        // Utiliser une clé de test Stripe ou configurer via env
        $stripeKey = config('services.stripe.secret', 'sk_test_dummy_key');
        
        // Vérifier si on a une vraie clé Stripe
        if ($stripeKey && $stripeKey !== 'sk_test_dummy_key' && strpos($stripeKey, 'sk_test_') === 0) {
            Stripe::setApiKey($stripeKey);
        }
    }

    private function isStripeConfigured()
    {
        $stripeKey = config('services.stripe.secret', 'sk_test_dummy_key');
        return $stripeKey && 
               $stripeKey !== 'sk_test_dummy_key' && 
               $stripeKey !== 'sk_test_demo_key' &&
               strpos($stripeKey, 'sk_test_') === 0 &&
               strlen($stripeKey) > 20; // Une vraie clé Stripe est beaucoup plus longue
    }

    public function creerIntentionPaiement(Request $request, Facture $facture)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise || $facture->franchise_id !== $franchise->id) {
            abort(403, 'Accès non autorisé.');
        }

        if ($facture->statut !== 'en_attente') {
            return response()->json(['error' => 'Cette facture ne peut pas être payée.'], 400);
        }

        try {
            if ($this->isStripeConfigured()) {
                // Créer une intention de paiement Stripe réelle
                $paymentIntent = PaymentIntent::create([
                    'amount' => round($facture->montant_ttc * 100), // Stripe utilise les centimes
                    'currency' => 'eur',
                    'description' => "Paiement facture {$facture->numero_facture}",
                    'metadata' => [
                        'facture_id' => $facture->id,
                        'franchise_id' => $franchise->id,
                        'numero_facture' => $facture->numero_facture,
                    ],
                    'automatic_payment_methods' => [
                        'enabled' => true,
                    ],
                ]);

                return response()->json([
                    'client_secret' => $paymentIntent->client_secret,
                    'montant' => $facture->montant_ttc,
                    'facture_id' => $facture->id,
                ]);
            } else {
                // Mode démo sans Stripe réel
                \Log::info('Mode démo: création intention paiement simulée', [
                    'facture_id' => $facture->id,
                    'montant' => $facture->montant_ttc
                ]);

                return response()->json([
                    'client_secret' => 'pi_demo_' . $facture->id . '_secret_demo',
                    'montant' => $facture->montant_ttc,
                    'facture_id' => $facture->id,
                    'demo_mode' => true,
                ]);
            }

        } catch (\Exception $e) {
            \Log::error('Erreur création intention paiement Stripe', [
                'facture_id' => $facture->id,
                'error' => $e->getMessage()
            ]);

            return response()->json(['error' => 'Erreur lors de la création du paiement.'], 500);
        }
    }

    public function confirmerPaiement(Request $request, Facture $facture)
    {
        $request->validate([
            'payment_intent_id' => 'required|string',
        ]);

        $franchise = auth()->user()->franchise;
        
        if (!$franchise || $facture->franchise_id !== $franchise->id) {
            abort(403, 'Accès non autorisé.');
        }

        try {
            if ($this->isStripeConfigured() && strpos($request->payment_intent_id, 'pi_demo_') !== 0) {
                // Récupérer l'intention de paiement depuis Stripe réel
                $stripe = new StripeClient(config('services.stripe.secret'));
                $paymentIntent = $stripe->paymentIntents->retrieve($request->payment_intent_id);

                if ($paymentIntent->status === 'succeeded') {
                    // Marquer la facture comme payée
                    $facture->update([
                        'statut' => 'payee',
                        'date_paiement' => now(),
                        'mode_paiement' => 'carte',
                        'reference_paiement' => $paymentIntent->id,
                        'notes' => 'Paiement effectué via Stripe'
                    ]);

                    // Créer une notification pour l'admin
                    \Log::info('Facture payée via Stripe', [
                        'facture_id' => $facture->id,
                        'montant' => $facture->montant_ttc,
                        'payment_intent' => $paymentIntent->id,
                        'franchise' => $franchise->nom_entreprise
                    ]);

                    return response()->json([
                        'success' => true,
                        'message' => 'Paiement confirmé avec succès.'
                    ]);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Le paiement n\'a pas été confirmé.'
                    ], 400);
                }
            } else {
                // Mode démo: simuler un paiement réussi
                $cardInfo = $request->input('card_info', []);
                $cardReference = 'DEMO_' . now()->format('YmdHis');
                
                // Créer une référence sécurisée (masquer le numéro de carte)
                if (isset($cardInfo['number'])) {
                    $maskedCard = '**** **** **** ' . substr(str_replace(' ', '', $cardInfo['number']), -4);
                    $cardReference .= '_' . $maskedCard;
                }
                
                \Log::info('Mode démo: paiement simulé confirmé', [
                    'facture_id' => $facture->id,
                    'montant' => $facture->montant_ttc,
                    'payment_intent_demo' => $request->payment_intent_id,
                    'franchise' => $franchise->nom_entreprise,
                    'card_holder' => $cardInfo['name'] ?? 'Non fourni'
                ]);

                // Marquer la facture comme payée en mode démo
                $facture->update([
                    'statut' => 'payee',
                    'date_paiement' => now(),
                    'mode_paiement' => 'carte',
                    'reference_paiement' => $cardReference,
                    'notes' => 'Paiement simulé (mode démo) - Porteur: ' . ($cardInfo['name'] ?? 'Non fourni')
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Paiement confirmé avec succès (mode démo).'
                ]);
            }

        } catch (\Exception $e) {
            \Log::error('Erreur confirmation paiement Stripe', [
                'facture_id' => $facture->id,
                'payment_intent_id' => $request->payment_intent_id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la confirmation du paiement.'
            ], 500);
        }
    }

    public function afficherPaiement(Facture $facture)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise || $facture->franchise_id !== $franchise->id) {
            abort(403, 'Accès non autorisé.');
        }

        if ($facture->statut !== 'en_attente') {
            return redirect()->route('franchise.factures.show', $facture)
                ->with('error', 'Cette facture ne peut pas être payée.');
        }

        return view('franchise.factures.payer', compact('facture'));
    }
}