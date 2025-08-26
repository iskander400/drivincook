<?php

namespace App\Http\Controllers\Franchise;

use App\Http\Controllers\Controller;
use App\Models\Franchise;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $franchise = $user->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        return view('franchise.profil.index', compact('user', 'franchise'));
    }

    public function updateProfil(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'telephone' => 'nullable|string|max:20',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'telephone' => $request->telephone,
        ];

        // Gestion de l'avatar
        if ($request->hasFile('avatar')) {
            // Supprimer l'ancien avatar s'il existe
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $userData['avatar'] = $avatarPath;
        }

        $user->update($userData);

        return redirect()->back()->with('success', 'Profil mis à jour avec succès.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'Mot de passe modifié avec succès.');
    }

    public function updateFranchise(Request $request)
    {
        $franchise = auth()->user()->franchise;
        
        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        $request->validate([
            'nom_entreprise' => 'required|string|max:255',
            'nom_contact' => 'required|string|max:255',
            'prenom_contact' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'telephone' => 'required|string|max:20',
            'adresse' => 'required|string',
            'code_postal' => 'required|string|max:10',
            'ville' => 'required|string|max:255',
            'siret' => 'nullable|string|max:20',
            'tva_intracommunautaire' => 'nullable|string|max:20',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
            'site_web' => 'nullable|url',
            'facebook' => 'nullable|url',
            'instagram' => 'nullable|url',
            'horaires_ouverture' => 'nullable|string',
        ]);

        $franchiseData = [
            'nom_entreprise' => $request->nom_entreprise,
            'nom_contact' => $request->nom_contact,
            'prenom_contact' => $request->prenom_contact,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'adresse' => $request->adresse,
            'code_postal' => $request->code_postal,
            'ville' => $request->ville,
            'siret' => $request->siret,
            'tva_intracommunautaire' => $request->tva_intracommunautaire,
            'description' => $request->description,
            'site_web' => $request->site_web,
            'facebook' => $request->facebook,
            'instagram' => $request->instagram,
            'horaires_ouverture' => $request->horaires_ouverture,
        ];

        // Gestion du logo
        if ($request->hasFile('logo')) {
            // Supprimer l'ancien logo s'il existe
            if ($franchise->logo && Storage::disk('public')->exists($franchise->logo)) {
                Storage::disk('public')->delete($franchise->logo);
            }

            $logoPath = $request->file('logo')->store('logos', 'public');
            $franchiseData['logo'] = $logoPath;
        }

        $franchise->update($franchiseData);

        return redirect()->back()->with('success', 'Informations de la franchise mises à jour avec succès.');
    }

    public function updateNotifications(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'notifications_email' => 'boolean',
            'notifications_sms' => 'boolean',
            'notifications_commandes' => 'boolean',
            'notifications_factures' => 'boolean',
            'notifications_stock' => 'boolean',
            'notifications_maintenance' => 'boolean',
        ]);

        $user->update([
            'notifications_email' => $request->has('notifications_email'),
            'notifications_sms' => $request->has('notifications_sms'),
            'notifications_commandes' => $request->has('notifications_commandes'),
            'notifications_factures' => $request->has('notifications_factures'),
            'notifications_stock' => $request->has('notifications_stock'),
            'notifications_maintenance' => $request->has('notifications_maintenance'),
        ]);

        return redirect()->back()->with('success', 'Préférences de notifications mises à jour.');
    }

    public function export()
    {
        $user = auth()->user();
        $franchise = $user->franchise;

        if (!$franchise) {
            return redirect()->route('login')->with('error', 'Aucune franchise associée à votre compte.');
        }

        // Préparer les données à exporter
        $data = [
            'utilisateur' => [
                'nom' => $user->name,
                'email' => $user->email,
                'telephone' => $user->telephone,
                'date_creation' => $user->created_at->format('d/m/Y'),
            ],
            'franchise' => [
                'nom_entreprise' => $franchise->nom_entreprise,
                'nom_contact' => $franchise->nom_contact,
                'prenom_contact' => $franchise->prenom_contact,
                'email' => $franchise->email,
                'telephone' => $franchise->telephone,
                'adresse' => $franchise->adresse,
                'code_postal' => $franchise->code_postal,
                'ville' => $franchise->ville,
                'siret' => $franchise->siret,
                'date_creation' => $franchise->created_at->format('d/m/Y'),
            ]
        ];

        $filename = 'donnees_' . $franchise->nom_entreprise . '_' . now()->format('Y-m-d') . '.json';
        
        return response()->json($data)
                        ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}