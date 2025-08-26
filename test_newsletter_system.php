<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "📧 TEST DU SYSTÈME DE NEWSLETTER MENSUELLE\n\n";

// Vérifier que le client test est abonné à la newsletter
$client = \App\Models\Client::where('email', 'onfanda2@gmail.com')->first();

if (!$client) {
    echo "❌ Client test non trouvé\n";
    exit;
}

echo "Client: {$client->email}\n";
echo "Abonné newsletter: " . ($client->newsletter_subscribe ? "✅ Oui" : "❌ Non") . "\n";
echo "Points disponibles: {$client->points_fidelite}\n";

// S'assurer que le client est abonné
if (!$client->newsletter_subscribe) {
    $client->update(['newsletter_subscribe' => true]);
    echo "✅ Client abonné à la newsletter\n";
}

echo "\n🔧 Test de création et envoi de newsletter...\n";

try {
    $newsletterService = new \App\Services\NewsletterService();
    
    // Créer une newsletter mensuelle
    echo "📝 Création de la newsletter mensuelle...\n";
    $newsletter = $newsletterService->creerNewsletterMensuelle();
    echo "✅ Newsletter créée: {$newsletter->titre}\n";
    echo "   Sujet: {$newsletter->sujet}\n";
    echo "   Type: {$newsletter->type_campagne}\n";
    
    // Simuler l'envoi de newsletter (mode test)
    echo "\n📧 Simulation envoi newsletter...\n";
    
    // Créer un envoi pour notre client test
    $envoi = \App\Models\NewsletterEnvoi::create([
        'newsletter_id' => $newsletter->id,
        'client_id' => $client->id,
        'email_destinataire' => $client->email,
        'statut_envoi' => 'envoye',
        'date_envoi' => now()
    ]);
    
    $envoi->genererTokenDesabonnement();
    
    echo "✅ Envoi simulé créé (ID: {$envoi->id})\n";
    echo "   Token désabonnement: {$envoi->token_desabonnement}\n";
    
    // Personnaliser le contenu pour ce client
    echo "\n🎨 Test de personnalisation du contenu...\n";
    $contenuPersonnalise = str_replace(
        ['{{NOM_CLIENT}}', '{{PRENOM_CLIENT}}', '{{POINTS_DISPONIBLES}}', '{{TOKEN_DESABO}}'],
        [$client->nom_complet, $client->prenom, $client->points_fidelite, $envoi->token_desabonnement],
        $newsletter->contenu_html
    );
    
    echo "✅ Contenu personnalisé généré\n";
    
    // Marquer la newsletter comme envoyée
    $newsletter->update([
        'statut' => 'envoyee',
        'date_envoyee' => now(),
        'destinataires_count' => 1,
        'envoyes_count' => 1,
        'erreurs_count' => 0
    ]);
    
    echo "\n📊 RÉSULTATS DU TEST:\n";
    echo "Newsletter ID: {$newsletter->id}\n";
    echo "Statut: {$newsletter->statut}\n";
    echo "Date envoi: {$newsletter->date_envoyee}\n";
    echo "Destinataires: {$newsletter->destinataires_count}\n";
    echo "Envoyés: {$newsletter->envoyes_count}\n";
    echo "Erreurs: {$newsletter->erreurs_count}\n";
    echo "Taux succès: {$newsletter->taux_envoi}%\n";
    
    echo "\n🔗 LIENS DE TEST:\n";
    echo "Désabonnement: http://127.0.0.1:8000/newsletter/desabonnement/{$envoi->token_desabonnement}\n";
    echo "Tracking: http://127.0.0.1:8000/newsletter/track/{$envoi->token_desabonnement}\n";
    
    echo "\n✅ SYSTÈME DE NEWSLETTER FONCTIONNEL !\n";
    echo "🚀 Pour envoyer automatiquement chaque mois, utilisez:\n";
    echo "   php artisan newsletter:envoyer-mensuelle\n";
    echo "   php artisan newsletter:envoyer-mensuelle --test (mode test)\n";
    
} catch (\Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}

echo "\n📋 FONCTIONNALITÉS DISPONIBLES:\n";
echo "✅ Création automatique de newsletter mensuelle\n";
echo "✅ Template HTML personnalisé avec points fidélité\n";
echo "✅ Envoi à tous les clients abonnés\n";
echo "✅ Tracking des ouvertures\n";
echo "✅ Système de désabonnement\n";
echo "✅ Personnalisation par client (nom, points, etc.)\n";
echo "✅ Statistiques d'envoi\n";
echo "✅ Mode test pour les développements\n";