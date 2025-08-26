<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Newsletter mensuelle automatique - envoi le 1er de chaque mois à 10h00
        $schedule->command('newsletter:envoyer-mensuelle')
                 ->monthlyOn(1, '10:00')
                 ->withoutOverlapping()
                 ->runInBackground()
                 ->appendOutputTo(storage_path('logs/newsletter-mensuelle.log'));

        // Newsletter mensuelle de rappel - envoi le 15 de chaque mois à 14h00 (optionnel)
        // $schedule->command('newsletter:envoyer-mensuelle --force')
        //          ->monthlyOn(15, '14:00')
        //          ->withoutOverlapping()
        //          ->runInBackground()
        //          ->appendOutputTo(storage_path('logs/newsletter-mensuelle.log'));

        // Test de la newsletter - chaque dimanche à 9h00 (optionnel pour les tests)
        // $schedule->command('newsletter:envoyer-mensuelle --test')
        //          ->weeklyOn(0, '9:00')
        //          ->withoutOverlapping()
        //          ->runInBackground()
        //          ->appendOutputTo(storage_path('logs/newsletter-test.log'));
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}