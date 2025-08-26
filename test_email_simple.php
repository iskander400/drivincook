<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Mail;

echo "🧪 TEST D'ENVOI EMAIL SIMPLE\n\n";

$emailTest = 'onfanda2@gmail.com'; // Test vers le client

try {
    echo "📤 Envoi en cours vers $emailTest...\n";
    
    Mail::raw('Ceci est un test d\'envoi depuis DRIV\'N COOK. Si vous recevez ce message, la configuration email fonctionne !', function ($message) use ($emailTest) {
        $message->to($emailTest)
                ->subject('🧪 Test Email - DRIV\'N COOK')
                ->from(config('mail.from.address'), config('mail.from.name'));
    });
    
    echo "✅ Email envoyé avec succès !\n";
    echo "📧 Vérifiez votre boîte mail (et les spams) dans 1-2 minutes\n\n";
    
    echo "🔍 POINTS À VÉRIFIER :\n";
    echo "1. Boîte de réception principale\n";
    echo "2. Dossier SPAM/COURRIER INDÉSIRABLE\n";
    echo "3. Onglet Promotions (Gmail)\n";
    echo "4. Patientez 2-3 minutes pour la livraison\n\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR : " . $e->getMessage() . "\n";
    echo "📋 Vérifiez :\n";
    echo "- Votre mot de passe d'application Gmail\n";
    echo "- La connexion internet\n";
    echo "- Que la 2FA est activée sur Gmail\n";
}