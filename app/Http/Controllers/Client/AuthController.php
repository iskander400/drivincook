<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('client.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('client')->attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            
            return redirect()->intended(route('client.dashboard'))->with('success', 'Connexion réussie !');
        }

        return back()->withErrors([
            'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
        ])->onlyInput('email');
    }

    public function showRegisterForm()
    {
        return view('client.auth.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:clients',
            'telephone' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'date_naissance' => 'nullable|date|before:today',
            'genre' => 'nullable|in:homme,femme,autre',
            'adresse' => 'nullable|string',
            'ville' => 'nullable|string|max:255',
            'code_postal' => 'nullable|string|max:10',
            'langue_preference' => 'required|in:fr,en,es',
            'newsletter_subscribe' => 'boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $client = Client::create([
            'prenom' => $request->prenom,
            'nom' => $request->nom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'password' => Hash::make($request->password),
            'date_naissance' => $request->date_naissance,
            'genre' => $request->genre,
            'adresse' => $request->adresse,
            'ville' => $request->ville,
            'code_postal' => $request->code_postal,
            'langue_preference' => $request->langue_preference ?? 'fr',
            'newsletter_subscribe' => $request->boolean('newsletter_subscribe'),
            'compte_actif' => true,
        ]);

        // Créer automatiquement sa carte de fidélité
        $client->carteFidelite()->create([
            'numero_carte' => 'CF' . str_pad($client->id, 8, '0', STR_PAD_LEFT),
            'points_available' => 0,
            'points_accumulated' => 0,
            'points_used' => 0,
            'statut' => 'bronze',
            'date_creation' => now(),
            'date_activation' => now(),
        ]);

        Auth::guard('client')->login($client);

        return redirect()->route('client.dashboard')->with('success', 'Inscription réussie ! Bienvenue chez DrivnCook !');
    }

    public function logout(Request $request)
    {
        Auth::guard('client')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('client.login')->with('success', 'Déconnexion réussie !');
    }
}