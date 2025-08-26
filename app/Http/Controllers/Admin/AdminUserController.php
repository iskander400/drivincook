<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules;

class AdminUserController extends Controller
{
    /**
     * Display a listing of the admin users.
     */
    public function index()
    {
        $users = User::where('type', 'admin')
                     ->orderBy('name', 'asc')
                     ->paginate(15);

        $statistics = [
            'total_admins' => User::where('type', 'admin')->count(),
            'total_franchisés' => User::where('type', 'franchise')->count(),
        ];

        return view('admin.users.index', compact('users', 'statistics'));
    }

    /**
     * Show the form for creating a new admin user.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created admin user in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => 'required|in:admin',
        ]);

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'type' => $request->role, // Utiliser 'type' au lieu de 'role'
                'email_verified_at' => now(), // Auto-vérifier les comptes admin
            ]);

            Log::info('Nouvel utilisateur admin créé', [
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'type' => $user->type,
                'created_by' => auth()->id()
            ]);

            return redirect()->route('admin.users.index')
                ->with('success', "Utilisateur {$user->name} créé avec succès avec le rôle {$user->type}.");

        } catch (\Exception $e) {
            Log::error('Erreur création utilisateur admin : ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de la création de l\'utilisateur.')
                ->withInput();
        }
    }

    /**
     * Display the specified admin user.
     */
    public function show(User $user)
    {
        // S'assurer que l'utilisateur est admin ou franchise
        if (!in_array($user->type, ['admin', 'franchise'])) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Utilisateur non trouvé.');
        }

        $statistics = [];

        if ($user->type === 'franchise') {
            // Statistiques pour les franchisés
            $franchise = $user->franchise;
            if ($franchise) {
                $statistics = [
                    'total_commandes' => $franchise->commandesClients()->count(),
                    'ca_total' => $franchise->commandesClients()
                        ->whereIn('statut', ['confirmee', 'en_preparation', 'prete', 'livree'])
                        ->sum('montant_total'),
                    'last_login' => $user->updated_at,
                ];
            }
        } else {
            // Statistiques pour les admins
            $statistics = [
                'created_at' => $user->created_at,
                'last_login' => $user->updated_at,
                'total_actions' => 'N/A', // Vous pouvez ajouter un log d'actions plus tard
            ];
        }

        return view('admin.users.show', compact('user', 'statistics'));
    }

    /**
     * Show the form for editing the specified admin user.
     */
    public function edit(User $user)
    {
        // S'assurer que l'utilisateur est admin ou franchise
        if (!in_array($user->type, ['admin', 'franchise'])) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Utilisateur non trouvé.');
        }

        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified admin user in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'role' => 'required|in:admin,franchise',
        ]);

        try {
            $updateData = [
                'name' => $request->name,
                'email' => $request->email,
                'type' => $request->role, // Utiliser 'type' au lieu de 'role'
            ];

            // Mettre à jour le mot de passe seulement s'il est fourni
            if ($request->filled('password')) {
                $updateData['password'] = Hash::make($request->password);
            }

            $user->update($updateData);

            Log::info('Utilisateur admin modifié', [
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'type' => $user->type,
                'updated_by' => auth()->id()
            ]);

            return redirect()->route('admin.users.show', $user)
                ->with('success', "Utilisateur {$user->name} mis à jour avec succès.");

        } catch (\Exception $e) {
            Log::error('Erreur mise à jour utilisateur admin : ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de la mise à jour de l\'utilisateur.')
                ->withInput();
        }
    }

    /**
     * Remove the specified admin user from storage.
     */
    public function destroy(User $user)
    {
        // Seul l'admin principal peut supprimer d'autres administrateurs
        if (auth()->user()->email !== 'admin@drivncook.fr') {
            return back()->with('error', 'Seul l\'administrateur principal peut supprimer des utilisateurs.');
        }

        // Empêcher la suppression de soi-même
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        // S'assurer que l'utilisateur est admin ou franchise
        if (!in_array($user->type, ['admin', 'franchise'])) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Utilisateur non trouvé.');
        }

        try {
            $userName = $user->name;
            $user->delete();

            Log::info('Utilisateur admin supprimé', [
                'user_id' => $user->id,
                'name' => $userName,
                'deleted_by' => auth()->id()
            ]);

            return redirect()->route('admin.users.index')
                ->with('success', "Utilisateur {$userName} supprimé avec succès.");

        } catch (\Exception $e) {
            Log::error('Erreur suppression utilisateur admin : ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de la suppression de l\'utilisateur.');
        }
    }
}