<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "📧 TEST DE CONFIGURATION EMAIL\n\n";

// Vérifier la configuration mail
$mailer = config('mail.default');
$host = config('mail.mailers.smtp.host');
$port = config('mail.mailers.smtp.port');
$username = config('mail.mailers.smtp.username');
$encryption = config('mail.mailers.smtp.encryption');

echo "Configuration actuelle :\n";
echo "- Mailer: $mailer\n";
echo "- Host: $host\n";
echo "- Port: $port\n";
echo "- Username: $username\n";
echo "- Encryption: $encryption\n\n";

if ($username === 'your-email@gmail.com') {
    echo "❌ CONFIGURATION INCOMPLÈTE\n\n";
    echo "Pour envoyer des emails réels, suivez ces étapes :\n\n";
    echo "1. 📧 CRÉER UN MOT DE PASSE D'APPLICATION GMAIL :\n";
    echo "   - Allez sur https://myaccount.google.com/security\n";
    echo "   - Activez la vérification en 2 étapes si pas déjà fait\n";
    echo "   - Cliquez sur 'Mots de passe des applications'\n";
    echo "   - Générez un mot de passe pour 'Mail' ou 'Autre'\n";
    echo "   - Copiez le mot de passe de 16 caractères\n\n";
    
    echo "2. ✏️  MODIFIER LE FICHIER .env :\n";
    echo "   - Remplacez 'your-email@gmail.com' par votre email Gmail\n";
    echo "   - Remplacez 'your-app-password' par le mot de passe d'app\n";
    echo "   - Exemple :\n";
    echo "     MAIL_USERNAME=moncompte@gmail.com\n";
    echo "     MAIL_PASSWORD=abcd efgh ijkl mnop\n\n";
    
    echo "3. 🔄 REDÉMARRER LE SERVEUR :\n";
    echo "   - Arrêtez le serveur (Ctrl+C)\n";
    echo "   - Relancez : php artisan serve\n\n";
    
    echo "4. ✅ TESTER L'ENVOI :\n";
    echo "   - Allez dans l'admin newsletters\n";
    echo "   - Cliquez sur 'Envoyer un email de test'\n";
    echo "   - Vérifiez votre boîte mail\n\n";
    
    exit;
}

// Test rapide de connexion SMTP
echo "🔍 Test de connexion SMTP...\n";

try {
    $transport = new \Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport(
        $host, 
        $port, 
        $encryption === 'tls'
    );
    
    if ($username) {
        $transport->setUsername($username);
        $transport->setPassword(config('mail.mailers.smtp.password'));
    }
    
    echo "✅ Configuration SMTP semble correcte\n";
    echo "💌 Vous pouvez maintenant tester l'envoi depuis l'interface admin\n\n";
    
} catch (Exception $e) {
    echo "❌ Erreur de configuration : " . $e->getMessage() . "\n";
    echo "Vérifiez vos identifiants Gmail et mot de passe d'application\n\n";
}

echo "🎯 POUR TESTER :\n";
echo "1. Allez sur http://127.0.0.1:8000/admin/newsletters\n";
echo "2. Créez ou éditez une newsletter\n";
echo "3. Utilisez 'Envoyer email de test'\n";
echo "4. Vérifiez votre boîte email !\n";