<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Mail;
use App\Services\NewsletterService;
use App\Models\Newsletter;
use App\Models\Client;
use App\Mail\NewsletterMail;

echo "📧 TEST NEWSLETTER SIMPLIFIÉE\n\n";

$emailTest = 'onfanda2@gmail.com';

// Récupérer le client
$client = Client::where('email', $emailTest)->first();
if (!$client) {
    echo "❌ Client non trouvé\n";
    exit;
}

// Créer une newsletter de test
$newsletter = new Newsletter([
    'titre' => 'Test Newsletter Simplifiée',
    'sujet' => 'Vos avantages fidélité DRIV\'N COOK',
    'type_campagne' => 'fidelite',
    'contenu_html' => 'Template sera généré automatiquement',
    'statut' => 'brouillon'
]);
$newsletter->id = 999; // ID factice pour le test

try {
    echo "📤 Création newsletter avec template simplifié...\n";
    
    $newsletterService = app(NewsletterService::class);
    $newsletterService->envoyerTestNewsletter($newsletter, $emailTest);
    
    echo "✅ Newsletter simplifiée envoyée !\n";
    echo "📧 Ce template sans gradients/couleurs vives a plus de chances d'arriver en boîte principale\n";
    echo "🎯 Vérifiez votre boîte mail dans 1-2 minutes\n\n";
    
    echo "✨ AMÉLIORATIONS DU TEMPLATE :\n";
    echo "- Suppression des gradients colorés\n";
    echo "- Design épuré avec bordures simples\n";
    echo "- Couleurs sobres (noir/gris)\n";
    echo "- Moins d'emojis\n";
    echo "- Structure simple et claire\n\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR : " . $e->getMessage() . "\n";
}