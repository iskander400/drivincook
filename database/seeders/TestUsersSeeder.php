<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Franchise;
use App\Models\Entrepot;

class TestUsersSeeder extends Seeder
{
    public function run()
    {
        // Créer un utilisateur admin
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@drivncook.fr'],
            [
                'name' => 'Administrateur DrivnCook',
                'password' => Hash::make('admin123'),
                'type' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Créer un franchisé de test actif
        $franchiseUser = User::firstOrCreate(
            ['email' => 'jean.dupont@gmail.com'],
            [
                'name' => 'Jean Dupont',
                'password' => Hash::make('franchise123'),
                'type' => 'franchise',
                'email_verified_at' => now(),
            ]
        );

        // Créer la franchise associée si elle n'existe pas
        $entrepot = Entrepot::first();
        if ($entrepot && !$franchiseUser->franchise) {
            Franchise::firstOrCreate(
                ['user_id' => $franchiseUser->id],
                [
                    'entrepot_id' => $entrepot->id,
                    'nom_entreprise' => 'Dupont Food Truck',
                    'numero_franchise' => 'FR0001',
                    'date_signature' => now()->subMonths(6),
                    'droit_entree' => 50000.00,
                    'pourcentage_ca' => 4.00,
                    'actif' => true,
                    'notes' => 'Franchise de test - Compte actif pour démonstration',
                ]
            );
        }

        // Créer un franchisé en attente de validation
        $pendingUser = User::firstOrCreate(
            ['email' => 'marie.martin@gmail.com'],
            [
                'name' => 'Marie Martin',
                'password' => Hash::make('test123'),
                'type' => 'franchise',
                'email_verified_at' => now(),
            ]
        );

        // Créer la franchise en attente
        if ($entrepot && !$pendingUser->franchise) {
            Franchise::firstOrCreate(
                ['user_id' => $pendingUser->id],
                [
                    'entrepot_id' => $entrepot->id,
                    'nom_entreprise' => 'Martin Cuisine Mobile',
                    'numero_franchise' => 'FR0002',
                    'date_signature' => now(),
                    'droit_entree' => 50000.00,
                    'pourcentage_ca' => 4.00,
                    'actif' => false, // En attente de validation
                    'notes' => 'Inscription automatique - Je souhaite développer une cuisine mobile de qualité dans ma région',
                ]
            );
        }

        $this->command->info('Utilisateurs de test créés avec succès !');
        $this->command->info('Admin: admin@drivncook.fr / admin123');
        $this->command->info('Franchisé actif: jean.dupont@gmail.com / franchise123');
        $this->command->info('Franchisé en attente: marie.martin@gmail.com / test123');
    }
}