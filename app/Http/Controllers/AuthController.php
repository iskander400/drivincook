<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Franchise;
use App\Models\Entrepot;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function showRegisterForm()
    {
        $entrepots = Entrepot::where('actif', true)->get();
        return view('auth.register', compact('entrepots'));
    }

    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'telephone' => 'required|string|max:20',
            'date_naissance' => 'required|date|before:-18 years',
            'password' => 'required|string|min:8|confirmed',
            'nom_entreprise' => 'required|string|max:255',
            'entrepot_id' => 'required|exists:entrepots,id',
            'motivation' => 'nullable|string|max:1000',
            'accept_conditions' => 'required|accepted',
        ], [
            'email.unique' => 'Cette adresse email est déjà utilisée.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'date_naissance.required' => 'La date de naissance est obligatoire.',
            'date_naissance.before' => 'Vous devez être majeur (18 ans minimum) pour devenir franchisé.',
            'accept_conditions.required' => 'Vous devez accepter les conditions de franchise.',
            'entrepot_id.required' => 'Veuillez sélectionner un entrepôt.',
            'entrepot_id.exists' => 'L\'entrepôt sélectionné n\'existe pas.',
        ]);

        try {
            // Créer l'utilisateur
            $user = User::create([
                'name' => $validatedData['prenom'] . ' ' . $validatedData['nom'],
                'email' => $validatedData['email'],
                'date_naissance' => $validatedData['date_naissance'],
                'password' => Hash::make($validatedData['password']),
                'type' => 'franchise',
            ]);

            // Générer le numéro de franchise
            $lastFranchise = Franchise::orderBy('id', 'desc')->first();
            $nextNumber = $lastFranchise ? (int)substr($lastFranchise->numero_franchise, 2) + 1 : 1;
            $numeroFranchise = 'FR' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            // Créer la franchise (en attente de validation)
            $franchise = Franchise::create([
                'user_id' => $user->id,
                'entrepot_id' => $validatedData['entrepot_id'],
                'nom_entreprise' => $validatedData['nom_entreprise'],
                'numero_franchise' => $numeroFranchise,
                'date_signature' => now(), // Date de demande
                'droit_entree' => 50000.00,
                'pourcentage_ca' => 4.00,
                'actif' => false, // En attente de validation admin
                'status' => 'pending', // Statut en attente
                'notes' => 'Inscription automatique - ' . ($validatedData['motivation'] ?? 'Aucune motivation fournie'),
            ]);

            // Connecter automatiquement l'utilisateur
            Auth::login($user);

            return redirect()->route('franchise.dashboard')
                ->with('success', 'Votre compte a été créé avec succès ! Votre demande de franchise (' . $numeroFranchise . ') est en cours de traitement. Vous recevrez une confirmation sous 48h.');

        } catch (\Exception $e) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['error' => 'Une erreur est survenue lors de la création de votre compte. Veuillez réessayer.']);
        }
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            } else {
                return redirect()->route('franchise.dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'Les informations d\'identification fournies ne correspondent pas à nos enregistrements.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('front.home');
    }
}