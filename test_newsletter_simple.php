<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Mail;
use App\Mail\NewsletterMail;
use App\Models\Newsletter;
use App\Models\Client;

echo "📧 TEST NEWSLETTER SIMPLE\n\n";

$emailTest = 'onfanda2@gmail.com';

// Créer un contenu simple sans trop de HTML
$contenuSimple = "
Bonjour,

Nous espérons que vous allez bien !

VOTRE STATUT FIDÉLITÉ :
- Points actuels : 150 points
- Statut : Client Bronze

AVANTAGES DISPONIBLES :
- 5% de réduction sur votre prochaine commande
- Livraison gratuite à partir de 30€
- Accès prioritaire aux nouvelles offres

Pour utiliser vos points, rendez-vous sur notre site : http://127.0.0.1:8000

Cordialement,
L'équipe DRIV'N COOK
";

try {
    echo "📤 Envoi newsletter simple vers $emailTest...\n";
    
    Mail::raw($contenuSimple, function ($message) use ($emailTest) {
        $message->to($emailTest)
                ->subject('🎯 Vos avantages fidélité - DRIV\'N COOK')
                ->from('ocknfanda@gmail.com', 'DRIV\'N COOK');
    });
    
    echo "✅ Newsletter simple envoyée !\n";
    echo "📧 Cette version a plus de chances d'arriver en boîte principale\n\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR : " . $e->getMessage() . "\n";
}