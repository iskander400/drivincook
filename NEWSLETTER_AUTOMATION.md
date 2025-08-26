# Configuration de l'Envoi Automatique des Newsletters

## Vue d'ensemble

Le système d'envoi automatique des newsletters a été configuré pour envoyer mensuellement des newsletters de fidélité à tous les clients abonnés.

## Commande Artisan

### Commande principale
```bash
php artisan newsletter:envoyer-mensuelle
```

### Options disponibles
- `--force` : Forcer l'envoi même si une newsletter a déjà été envoyée ce mois
- `--test` : Mode test - envoie uniquement à quelques clients de test

### Exemples d'utilisation
```bash
# Envoi normal (respecte la limite d'une newsletter par mois)
php artisan newsletter:envoyer-mensuelle

# Envoi forcé 
php artisan newsletter:envoyer-mensuelle --force

# Test avec envoi limité
php artisan newsletter:envoyer-mensuelle --test

# Test forcé
php artisan newsletter:envoyer-mensuelle --test --force
```

## Configuration du Planificateur Laravel

Le planificateur est configuré dans `app/Console/Kernel.php` :

```php
// Newsletter mensuelle automatique - envoi le 1er de chaque mois à 10h00
$schedule->command('newsletter:envoyer-mensuelle')
         ->monthlyOn(1, '10:00')
         ->withoutOverlapping()
         ->runInBackground()
         ->appendOutputTo(storage_path('logs/newsletter-mensuelle.log'));
```

## Configuration du Cron Job (Serveur de Production)

Pour activer l'envoi automatique sur le serveur, ajoutez cette ligne au crontab :

### 1. Ouvrir le crontab
```bash
crontab -e
```

### 2. Ajouter la ligne suivante
```bash
* * * * * cd /chemin/vers/drivincook && php artisan schedule:run >> /dev/null 2>&1
```

**Important** : Remplacez `/chemin/vers/drivincook` par le chemin réel vers votre application.

### 3. Exemple pour un serveur avec le chemin complet
```bash
* * * * * cd /var/www/html/drivincook && php artisan schedule:run >> /dev/null 2>&1
```

## Logs et Monitoring

### Logs automatiques
- Les envois automatiques sont loggés dans : `storage/logs/newsletter-mensuelle.log`
- Les erreurs Laravel : `storage/logs/laravel.log`

### Vérifier les logs
```bash
# Voir les logs de newsletter
tail -f storage/logs/newsletter-mensuelle.log

# Voir tous les logs Laravel
tail -f storage/logs/laravel.log
```

## Fonctionnalités du Système

### Protection contre les doublons
- Le système vérifie automatiquement si une newsletter a déjà été envoyée ce mois
- Utilise `--force` pour contourner cette protection

### Mode test
- Le mode `--test` envoie à seulement 2 clients pour les tests
- Crée une newsletter temporaire qui est supprimée après envoi

### Templates automatiques
- Template HTML responsive avec informations de fidélité personnalisées
- Template texte alternatif pour les clients qui ne supportent pas HTML
- Variables personnalisées : points, niveau, nom, etc.

### Statistiques en temps réel
- Compteur d'envois réussis/échoués
- Logs détaillés pour debug
- Taux de succès affiché

## Maintenance

### Vérifier que le cron fonctionne
```bash
# Tester manuellement le planificateur
php artisan schedule:run

# Lister les tâches planifiées
php artisan schedule:list
```

### Forcer un envoi manuel
```bash
php artisan newsletter:envoyer-mensuelle --force
```

### En cas de problème
1. Vérifier les logs : `storage/logs/laravel.log`
2. Tester manuellement : `php artisan newsletter:envoyer-mensuelle --test`
3. Vérifier la configuration SMTP dans `.env`
4. Vérifier que les clients ont `newsletter_subscribe = true`

## Configuration de Production

### Variables d'environnement importantes
```env
# Configuration email
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD="votre-mot-de-passe-application"
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="votre-email@gmail.com"
MAIL_FROM_NAME="DRIV'N COOK"

# Activer les logs
LOG_CHANNEL=single
LOG_LEVEL=info
```

### Recommandations
- Testez d'abord avec `--test` avant la mise en production
- Surveillez les logs pendant les premiers envois
- Configurez des alertes en cas d'échec d'envoi
- Sauvegardez régulièrement la base de données

## Support

En cas de problème, vérifiez dans l'ordre :
1. Configuration SMTP (`.env`)
2. Permissions de fichiers (`storage/logs/`)
3. Cron job configuré
4. Clients abonnés existants dans la base
5. Logs d'erreur détaillés