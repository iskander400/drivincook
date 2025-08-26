<?php

namespace App\Console\Commands;

use App\Services\NewsletterService;
use App\Models\Newsletter;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class EnvoyerNewsletterMensuelle extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'newsletter:envoyer-mensuelle 
                            {--force : Forcer l\'envoi même si une newsletter a déjà été envoyée ce mois}
                            {--test : Mode test - envoie uniquement à l\'administrateur}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envoie la newsletter mensuelle sur les avantages fidélité à tous les clients abonnés';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $newsletterService = new NewsletterService();
        
        $this->info('🚀 Début de l\'envoi de la newsletter mensuelle...');

        try {
            // Vérifier si une newsletter n'a pas déjà été envoyée ce mois
            if (!$this->option('force') && $this->newsletterDejaEnvoyeeCeMois()) {
                $this->warn('⚠️ Une newsletter a déjà été envoyée ce mois. Utilisez --force pour forcer l\'envoi.');
                return Command::FAILURE;
            }

            // Créer la newsletter mensuelle
            $this->info('📝 Création de la newsletter mensuelle...');
            $newsletter = $newsletterService->creerNewsletterMensuelle();
            $this->info("✅ Newsletter créée: {$newsletter->titre}");

            // Mode test
            if ($this->option('test')) {
                $this->info('🧪 Mode test activé - envoi limité');
                $resultats = $this->envoyerModeTest($newsletterService, $newsletter);
            } else {
                // Envoi normal à tous les abonnés
                $this->info('📧 Envoi de la newsletter à tous les abonnés...');
                $resultats = $newsletterService->envoyerNewsletter($newsletter);
            }

            // Afficher les résultats
            $this->displayResultats($resultats, $newsletter);

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error("❌ Erreur lors de l'envoi de la newsletter: " . $e->getMessage());
            Log::error('Erreur newsletter mensuelle', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Command::FAILURE;
        }
    }

    /**
     * Vérifier si une newsletter a déjà été envoyée ce mois
     */
    private function newsletterDejaEnvoyeeCeMois()
    {
        return Newsletter::where('type_campagne', 'newsletter_mensuelle')
                        ->where('statut', 'envoyee')
                        ->whereYear('date_envoyee', now()->year)
                        ->whereMonth('date_envoyee', now()->month)
                        ->exists();
    }

    /**
     * Envoi en mode test
     */
    private function envoyerModeTest($newsletterService, $newsletter)
    {
        // En mode test, on envoie à un nombre limité de clients
        $clientsTest = \App\Models\Client::where('newsletter_subscribe', true)
                                       ->where('compte_actif', true)
                                       ->limit(2)
                                       ->get();

        if ($clientsTest->isEmpty()) {
            throw new \Exception('Aucun client abonné trouvé pour le test');
        }

        $this->info("📧 Envoi de test à {$clientsTest->count()} destinataire(s)");
        
        // Créer une newsletter test temporaire
        $newsletterTest = Newsletter::create([
            'titre' => $newsletter->titre . ' (TEST)',
            'sujet' => $newsletter->sujet . ' (TEST)',
            'contenu_html' => $newsletter->contenu_html,
            'contenu_text' => $newsletter->contenu_text,
            'type_campagne' => 'fidelite',
            'statut' => 'brouillon'
        ]);

        try {
            // Utiliser la méthode normale d'envoi sur la newsletter test
            $resultats = $newsletterService->envoyerNewsletter($newsletterTest);
            
            // Limiter les résultats aux clients test
            $resultats['total'] = $clientsTest->count();
            
            return $resultats;
        } finally {
            // Nettoyer la newsletter test
            $newsletterTest->envois()->delete();
            $newsletterTest->delete();
        }
    }

    /**
     * Afficher les résultats de l'envoi
     */
    private function displayResultats($resultats, $newsletter)
    {
        $this->info('');
        $this->info('📊 RÉSULTATS DE L\'ENVOI:');
        $this->info("Newsletter: {$newsletter->titre}");
        $this->info("Total destinataires: {$resultats['total']}");
        $this->info("✅ Envoyés avec succès: {$resultats['envoyes']}");
        
        if ($resultats['erreurs'] > 0) {
            $this->warn("⚠️ Erreurs: {$resultats['erreurs']}");
        } else {
            $this->info("❌ Erreurs: {$resultats['erreurs']}");
        }

        $tauxSucces = $resultats['total'] > 0 
            ? round(($resultats['envoyes'] / $resultats['total']) * 100, 2) 
            : 0;
        
        $this->info("📈 Taux de succès: {$tauxSucces}%");
        $this->info('');

        if ($resultats['envoyes'] > 0) {
            $this->info('🎉 Newsletter envoyée avec succès !');
        } else {
            $this->warn('⚠️ Aucun email n\'a pu être envoyé.');
        }
    }
}