<?php

namespace App\Services;

use App\Models\Newsletter;
use App\Models\NewsletterEnvoi;
use App\Models\Client;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\NewsletterMail;

class NewsletterService
{
    /**
     * Créer une newsletter mensuelle sur les avantages fidélité
     */
    public function creerNewsletterMensuelle()
    {
        $newsletter = Newsletter::create([
            'titre' => 'Newsletter Fidélité - ' . now()->format('F Y'),
            'sujet' => 'Découvrez vos avantages fidélité DRIV\'N COOK - ' . now()->format('F Y'),
            'contenu_html' => $this->genererContenuNewsletterFidelite(),
            'contenu_text' => $this->genererContenuTexteFidelite(),
            'type_campagne' => 'newsletter_mensuelle',
            'statut' => 'plannifiee',
            'date_planifiee' => now(),
            'template_utilise' => 'fidelite_mensuelle',
            'metadonnees' => [
                'mois' => now()->month,
                'annee' => now()->year,
                'theme' => 'avantages_fidelite'
            ]
        ]);

        Log::info('Newsletter mensuelle créée', [
            'newsletter_id' => $newsletter->id,
            'titre' => $newsletter->titre
        ]);

        return $newsletter;
    }

    /**
     * Envoyer une newsletter à tous les clients abonnés
     */
    public function envoyerNewsletter(Newsletter $newsletter)
    {
        if (!$newsletter->peutEtreModifiee()) {
            throw new \Exception('Cette newsletter ne peut plus être envoyée');
        }

        // Récupérer tous les clients abonnés à la newsletter
        $clients = Client::where('newsletter_subscribe', true)
                        ->where('compte_actif', true)
                        ->get();

        $newsletter->update([
            'statut' => 'en_cours',
            'destinataires_count' => $clients->count()
        ]);

        Log::info('Début envoi newsletter', [
            'newsletter_id' => $newsletter->id,
            'destinataires' => $clients->count()
        ]);

        $envoyes = 0;
        $erreurs = 0;

        foreach ($clients as $client) {
            try {
                $envoi = $this->creerEnvoiPourClient($newsletter, $client);
                $this->envoyerEmailClient($newsletter, $client, $envoi);
                $envoyes++;
                
                if ($envoyes % 10 == 0) {
                    Log::info("Newsletter - {$envoyes} emails envoyés");
                }
                
            } catch (\Exception $e) {
                $erreurs++;
                Log::error('Erreur envoi newsletter', [
                    'newsletter_id' => $newsletter->id,
                    'client_id' => $client->id,
                    'erreur' => $e->getMessage()
                ]);
            }
        }

        $newsletter->update([
            'statut' => 'envoyee',
            'date_envoyee' => now(),
            'envoyes_count' => $envoyes,
            'erreurs_count' => $erreurs
        ]);

        Log::info('Newsletter envoyée avec succès', [
            'newsletter_id' => $newsletter->id,
            'envoyes' => $envoyes,
            'erreurs' => $erreurs
        ]);

        return [
            'envoyes' => $envoyes,
            'erreurs' => $erreurs,
            'total' => $clients->count()
        ];
    }

    /**
     * Créer un enregistrement d'envoi pour un client
     */
    public function creerEnvoiPourClient(Newsletter $newsletter, Client $client)
    {
        $envoi = NewsletterEnvoi::create([
            'newsletter_id' => $newsletter->id,
            'client_id' => $client->id,
            'email_destinataire' => $client->email,
            'statut_envoi' => 'en_attente'
        ]);

        $envoi->genererTokenDesabonnement();
        return $envoi;
    }

    /**
     * Envoyer l'email à un client spécifique
     */
    private function envoyerEmailClient(Newsletter $newsletter, Client $client, NewsletterEnvoi $envoi)
    {
        // Personnaliser le contenu pour ce client
        $contenuPersonnalise = $this->personnaliserContenu($newsletter->contenu_html, $client, $envoi);
        
        // Envoi direct simple sans classe Mailable complexe
        Mail::html($contenuPersonnalise, function ($message) use ($newsletter, $client) {
            $message->to($client->email)
                    ->subject($newsletter->sujet)
                    ->from(config('mail.from.address', 'noreply@drivncook.com'), config('mail.from.name', 'DRIV\'N COOK'));
        });

        $envoi->marquerCommeEnvoye();
        $newsletter->incrementerEnvoyes();
    }

    /**
     * Personnaliser le contenu de la newsletter pour un client
     */
    private function personnaliserContenu($contenuHtml, Client $client, NewsletterEnvoi $envoi)
    {
        $carte = $client->carteFidelite;
        
        $variables = [
            '{{NOM_CLIENT}}' => $client->nom_complet,
            '{{PRENOM_CLIENT}}' => $client->prenom,
            '{{POINTS_DISPONIBLES}}' => $carte ? $carte->points_available : 0,
            '{{POINTS_CUMULES}}' => $carte ? $carte->points_accumulated : 0,
            '{{NIVEAU_FIDELITE}}' => $carte ? ucfirst($carte->niveau) : 'Bronze',
            '{{TOKEN_DESABO}}' => $envoi->token_desabonnement,
            '{{MOIS_ACTUEL}}' => now()->format('F'),
            '{{ANNEE_ACTUELLE}}' => now()->year,
            '{{TOTAL_COMMANDES}}' => $client->commandesClients()->count(),
        ];

        return str_replace(array_keys($variables), array_values($variables), $contenuHtml);
    }

    /**
     * Générer le contenu HTML de la newsletter fidélité
     */
    private function genererContenuNewsletterFidelite()
    {
        return '
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Newsletter DRIV\'N COOK</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; margin: 0; padding: 20px; background-color: #ffffff; color: #333333; }
        .container { max-width: 600px; margin: 0 auto; }
        .header { border-bottom: 2px solid #333333; padding-bottom: 20px; margin-bottom: 30px; text-align: center; }
        .content { margin-bottom: 30px; }
        .points-box { border: 1px solid #cccccc; padding: 20px; margin: 20px 0; text-align: center; background-color: #f9f9f9; }
        .points-number { font-size: 24px; font-weight: bold; color: #333333; }
        .section { margin: 25px 0; padding: 15px 0; border-bottom: 1px solid #eeeeee; }
        .footer { border-top: 1px solid #cccccc; padding-top: 20px; margin-top: 40px; font-size: 14px; color: #666666; text-align: center; }
        .unsubscribe { font-size: 12px; color: #999999; margin-top: 20px; }
        .unsubscribe a { color: #999999; text-decoration: none; }
        .link { color: #0066cc; text-decoration: none; }
        .link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>DRIV\'N COOK</h1>
            <p>Newsletter {{MOIS_ACTUEL}} {{ANNEE_ACTUELLE}} - Vos avantages fidélité</p>
        </div>

        <!-- Content -->
        <div class="content">
            <p>Bonjour {{PRENOM_CLIENT}},</p>
            
            <p>Nous espérons que vous appréciez nos services. Voici un récapitulatif de votre programme de fidélité et des avantages disponibles.</p>

            <!-- Points Display -->
            <div class="points-box">
                <h2>Vos Points Fidélité</h2>
                <div class="points-number">{{POINTS_DISPONIBLES}} points</div>
                <p>Points totaux cumulés : {{POINTS_CUMULES}}</p>
                <p>Niveau actuel : {{NIVEAU_FIDELITE}}</p>
            </div>

            <!-- Avantages -->
            <div class="section">
                <h3>Comment ça marche</h3>
                <p><strong>Gagnez des points :</strong> 5 points par commande payée</p>
                <p><strong>Utilisez vos points :</strong> 10 points = 1€ de réduction</p>
                <p><strong>Vos points ne périment jamais</strong></p>
            </div>

            <div class="section">
                <h3>Niveaux de fidélité</h3>
                <p><strong>Bronze :</strong> 0-99 points</p>
                <p><strong>Argent :</strong> 100-299 points</p>
                <p><strong>Or :</strong> 300+ points</p>
                <p>Plus vous commandez, plus vous débloquez d\'avantages exclusifs !</p>
            </div>

            <div class="section">
                <h3>Liens utiles</h3>
                <p>Commander : <a href="http://127.0.0.1:8000/client/commande/etape1" class="link">Passer une commande</a></p>
                <p>Mes points : <a href="http://127.0.0.1:8000/client/dashboard" class="link">Consulter mon compte fidélité</a></p>
            </div>

            <div class="section">
                <h3>Conseils pour maximiser vos points</h3>
                <p>- Finalisez toujours vos commandes jusqu\'au paiement complet</p>
                <p>- Partagez DRIV\'N COOK avec vos proches</p>
                <p>- Restez connecté pour nos offres spéciales</p>
            </div>

            <div class="section">
                <h3>Vos statistiques</h3>
                <p>Total commandes réalisées : {{TOTAL_COMMANDES}}</p>
                <p>Merci pour votre confiance !</p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>DRIV\'N COOK</strong></p>
            <p>Votre cuisine préférée, livrée avec passion</p>
            
            <div class="unsubscribe">
                <p>Vous recevez cet email car vous êtes client chez DRIV\'N COOK.</p>
                <p><a href="http://127.0.0.1:8000/newsletter/desabonnement/{{TOKEN_DESABO}}">Se désabonner</a></p>
            </div>
        </div>
    </div>
</body>
</html>';
    }

    /**
     * Générer le contenu texte de la newsletter
     */
    private function genererContenuTexteFidelite()
    {
        return "
DRIV'N COOK - Newsletter Fidélité {{MOIS_ACTUEL}} {{ANNEE_ACTUELLE}}

Bonjour {{PRENOM_CLIENT}} !

VOS POINTS FIDÉLITÉ : {{POINTS_DISPONIBLES}} points disponibles
Points cumulés : {{POINTS_CUMULES}}
Niveau : {{NIVEAU_FIDELITE}}

VOS AVANTAGES :
✨ 5 points par commande confirmée et payée
💰 10 points = 1€ de réduction
🏆 Niveaux Bronze, Argent, Or avec avantages exclusifs
📱 Suivi en temps réel dans votre espace client

Voir votre compte : http://127.0.0.1:8000/client/dashboard
Commander : http://127.0.0.1:8000/client/commande/etape1

Merci pour votre fidélité !

Se désabonner : http://127.0.0.1:8000/newsletter/desabonnement/{{TOKEN_DESABO}}
";
    }

    /**
     * Marquer l'ouverture d'un email
     */
    public function marquerOuverture($tokenDesabonnement)
    {
        $envoi = NewsletterEnvoi::where('token_desabonnement', $tokenDesabonnement)->first();
        if ($envoi && !$envoi->date_ouverture) {
            $envoi->marquerCommeOuvert();
            Log::info('Email newsletter ouvert', ['envoi_id' => $envoi->id]);
        }
        return $envoi;
    }

    /**
     * Désabonner un client
     */
    public function desabonnerClient($tokenDesabonnement)
    {
        $envoi = NewsletterEnvoi::where('token_desabonnement', $tokenDesabonnement)->first();
        if ($envoi && $envoi->client) {
            $envoi->client->update(['newsletter_subscribe' => false]);
            Log::info('Client désabonné newsletter', ['client_id' => $envoi->client_id]);
            return $envoi->client;
        }
        return null;
    }

    /**
     * Envoyer un email de test de newsletter
     */
    public function envoyerTestNewsletter(Newsletter $newsletter, $emailTest)
    {
        // Chercher d'abord un vrai client avec cet email
        $clientReel = Client::where('email', $emailTest)->first();
        
        if ($clientReel) {
            // Utiliser les vraies données du client
            $clientTest = $clientReel;
            Log::info('Test newsletter avec client réel', [
                'email' => $emailTest,
                'client_id' => $clientReel->id,
                'points' => $clientReel->points_fidelite
            ]);
        } else {
            // Créer un client fictif si pas trouvé
            $clientTest = new Client([
                'prenom' => 'Client',
                'nom' => 'TEST',
                'email' => $emailTest,
                'points_fidelite' => 50
            ]);
            Log::info('Test newsletter avec client fictif', ['email' => $emailTest]);
        }

        // Créer un envoi temporaire avec token
        $envoiTest = new NewsletterEnvoi([
            'newsletter_id' => $newsletter->id,
            'email_destinataire' => $emailTest,
            'statut_envoi' => 'test'
        ]);
        $envoiTest->token_desabonnement = 'TEST_TOKEN_' . time();

        // Personnaliser le contenu avec les données du client (réel ou fictif)
        $contenuPersonnalise = $this->personnaliserContenuTest($newsletter->contenu_html, $clientTest, $envoiTest);
        
        // Envoyer l'email de test avec méthode simple
        Mail::html($contenuPersonnalise, function ($message) use ($emailTest, $newsletter) {
            $message->to($emailTest)
                    ->subject($newsletter->sujet)
                    ->from(config('mail.from.address', 'noreply@drivncook.com'), config('mail.from.name', 'DRIV\'N COOK'));
        });

        Log::info('Email de test newsletter envoyé', [
            'newsletter_id' => $newsletter->id,
            'email_test' => $emailTest
        ]);

        return true;
    }

    /**
     * Personnaliser le contenu pour un test
     */
    private function personnaliserContenuTest($contenuHtml, $clientTest, $envoiTest)
    {
        // Utiliser les vraies données du client ou des valeurs par défaut
        $pointsDisponibles = $clientTest->points_fidelite ?? 50;
        $pointsCumules = $pointsDisponibles + 50; // Simulation points totaux
        // Déterminer le niveau de fidélité
        if ($pointsDisponibles >= 300) {
            $niveauFidelite = 'Or';
        } elseif ($pointsDisponibles >= 100) {
            $niveauFidelite = 'Argent';
        } else {
            $niveauFidelite = 'Bronze';
        }

        $variables = [
            '{{NOM_CLIENT}}' => $clientTest->nom,
            '{{PRENOM_CLIENT}}' => $clientTest->prenom,
            '{{EMAIL_CLIENT}}' => $clientTest->email,
            '{{POINTS_DISPONIBLES}}' => $pointsDisponibles,
            '{{POINTS_CUMULES}}' => $pointsCumules,
            '{{NIVEAU_FIDELITE}}' => $niveauFidelite,
            '{{TOKEN_DESABO}}' => $envoiTest->token_desabonnement,
            '{{MOIS_ACTUEL}}' => now()->format('F'),
            '{{ANNEE_ACTUELLE}}' => now()->year,
            '{{TOTAL_COMMANDES}}' => 8,
        ];

        return str_replace(array_keys($variables), array_values($variables), $contenuHtml);
    }
}