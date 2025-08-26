<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Mail;
use App\Models\Client;

echo "📧 TEST EMAIL TEXTE PUR (SANS HTML)\n\n";

$emailTest = 'onfanda2@gmail.com';

// Récupérer le client réel
$client = Client::where('email', $emailTest)->first();
if (!$client) {
    echo "❌ Client non trouvé\n";
    exit;
}

echo "✅ Client : {$client->prenom} {$client->nom} - {$client->points_fidelite} points\n\n";

// Contenu en TEXTE BRUT uniquement
$contenuTexte = "
DRIV'N COOK - Newsletter Test Texte Pur

Bonjour {$client->prenom},

Ceci est un test d'email en TEXTE BRUT (sans HTML) pour vérifier si le problème vient du contenu HTML.

VOS VRAIES DONNEES :
- Nom complet : {$client->prenom} {$client->nom}
- Email : {$client->email}
- Points fidélité : {$client->points_fidelite} points

INFORMATIONS :
- Gagnez 5 points par commande payée
- 10 points = 1€ de réduction
- Vos points ne périment jamais

Pour commander : http://127.0.0.1:8000/client/commande/etape1

Cordialement,
L'équipe DRIV'N COOK

---
Si ce message arrive dans votre boîte principale, le problème vient des templates HTML.
";

try {
    echo "📤 Envoi email TEXTE PUR...\n";
    
    Mail::raw($contenuTexte, function ($message) use ($emailTest, $client) {
        $message->to($emailTest)
                ->subject('TEST TEXTE PUR - DRIV\'N COOK - Données de ' . $client->prenom)
                ->from('ocknfanda@gmail.com', 'DRIV\'N COOK');
    });
    
    echo "✅ Email TEXTE PUR envoyé avec succès !\n\n";
    
    echo "🎯 VÉRIFIEZ MAINTENANT VOTRE BOÎTE MAIL :\n";
    echo "📧 Sujet : 'TEST TEXTE PUR - DRIV'N COOK - Données de {$client->prenom}'\n\n";
    
    echo "📋 SI CET EMAIL ARRIVE :\n";
    echo "   → Le problème vient des templates HTML\n";
    echo "   → Il faut encore plus simplifier le HTML\n\n";
    
    echo "📋 SI CET EMAIL N'ARRIVE PAS :\n";
    echo "   → Le problème vient de la configuration email\n";
    echo "   → Vérifiez les paramètres Gmail SMTP\n\n";
    
} catch (Exception $e) {
    echo "❌ ERREUR : " . $e->getMessage() . "\n";
}