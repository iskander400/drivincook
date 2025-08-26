<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Langues supportées
        $supportedLocales = ['fr', 'en', 'es'];
        
        // Vérifier si une langue est demandée via l'URL
        if ($request->has('lang') && in_array($request->lang, $supportedLocales)) {
            Session::put('locale', $request->lang);
        }
        
        // Récupérer la langue de la session ou utiliser celle du client
        $locale = Session::get('locale');
        
        // Si pas de langue en session, essayer de détecter depuis le client connecté
        if (!$locale && auth('client')->check()) {
            $clientLocale = auth('client')->user()->langue_preference ?? 'fr';
            if (in_array($clientLocale, $supportedLocales)) {
                $locale = $clientLocale;
                Session::put('locale', $locale);
            }
        }
        
        // Si pas de langue trouvée, utiliser celle du navigateur ou par défaut
        if (!$locale) {
            $acceptLanguage = $request->header('Accept-Language');
            if ($acceptLanguage) {
                $preferredLanguage = substr($acceptLanguage, 0, 2);
                $locale = in_array($preferredLanguage, $supportedLocales) ? $preferredLanguage : 'fr';
            } else {
                $locale = 'fr';
            }
            Session::put('locale', $locale);
        }
        
        // Définir la langue de Laravel
        App::setLocale($locale);
        
        return $next($request);
    }
}
