<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Newsletter mensuelle automatique - envoi le 1er de chaque mois à 10h00
Schedule::command('newsletter:envoyer-mensuelle')
        ->monthlyOn(1, '10:00')
        ->withoutOverlapping()
        ->runInBackground()
        ->appendOutputTo(storage_path('logs/newsletter-mensuelle.log'));
