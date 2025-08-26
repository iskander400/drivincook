<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Mail;
use App\Models\Newsletter;
use App\Models\Client;
use App\Services\NewsletterService;

echo "🧪 TEST DES TEMPLATES ADMIN SIMPLIFIÉS\n\n";

$emailTest = 'onfanda2@gmail.com';

// Template newsletter mensuelle simplifié (comme celui de l'admin)
$templateSimple = '<!DOCTYPE html>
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>DRIV\'N COOK</h1>
            <p>Newsletter fidélité mensuelle</p>
        </div>
        <div class="content">
            <p>Bonjour {{PRENOM_CLIENT}},</p>
            
            <p>Voici votre récapitulatif mensuel du programme de fidélité et des avantages disponibles.</p>
            
            <div class="points-box">
                <h2>Vos Points Fidélité</h2>
                <div class="points-number">{{POINTS_DISPONIBLES}} points</div>
                <p>Utilisez vos points : 10 points = 1€ de réduction</p>
            </div>
            
            <div class="section">
                <h3>Ce mois-ci chez DRIV\'N COOK</h3>
                <p>- Nouveaux plats du chef disponibles</p>
                <p>- Programme fidélité enrichi</p>
                <p>- Livraisons optimisées</p>
                <p>- Offres spéciales pour nos clients fidèles</p>
            </div>
            
            <div class="section">
                <h3>Liens utiles</h3>
                <p>Commander : <a href="http://127.0.0.1:8000/client/commande/etape1" class="link">Passer une commande</a></p>
                <p>Mes points : <a href="http://127.0.0.1:8000/client/dashboard" class="link">Consulter mon compte</a></p>
            </div>
        </div>
        <div class="footer">
            <p><strong>DRIV\'N COOK</strong></p>
            <p>Merci pour votre fidélité !</p>
            <div class="unsubscribe">
                <p><a href="{{TOKEN_DESABO}}">Se désabonner</a></p>
            </div>
        </div>
    </div>
</body>
</html>';

try {
    echo "📤 Test du template admin simplifié...\n";
    
    // Créer une newsletter temporaire
    $newsletter = new Newsletter([
        'titre' => 'Test Template Admin Simplifié',
        'sujet' => 'Test template newsletter',
        'contenu_html' => $templateSimple,
        'type_campagne' => 'newsletter_mensuelle',
        'statut' => 'brouillon'
    ]);
    $newsletter->id = 999;
    
    // Personnaliser le contenu
    $contenuPersonnalise = str_replace(
        ['{{PRENOM_CLIENT}}', '{{POINTS_DISPONIBLES}}', '{{TOKEN_DESABO}}'],
        ['Jean', '150', '#'],
        $templateSimple
    );
    
    Mail::html($contenuPersonnalise, function ($message) use ($emailTest) {
        $message->to($emailTest)
                ->subject('Test Template Admin Simplifié - DRIV\'N COOK')
                ->from('ocknfanda@gmail.com', 'DRIV\'N COOK');
    });
    
    echo "✅ Template admin simplifié envoyé !\n";
    echo "📧 Ce template respecte les bonnes pratiques anti-spam :\n";
    echo "   - Couleurs sobres (noir/gris/blanc)\n";
    echo "   - Pas de gradients\n";
    echo "   - Design épuré\n";
    echo "   - Bordures simples\n";
    echo "   - Liens standards\n\n";
    
    echo "🎯 Vérifiez votre boîte mail dans 1-2 minutes !\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR : " . $e->getMessage() . "\n";
}