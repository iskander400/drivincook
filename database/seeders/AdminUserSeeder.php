<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Entrepot;
use App\Models\Franchise;
use App\Models\Camion;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer un entrepôt de test
        $entrepot = Entrepot::firstOrCreate([
            'nom' => 'Entrepôt Central Paris'
        ], [
            'adresse' => '123 Avenue de la République',
            'ville' => 'Paris',
            'code_postal' => '75011',
            'telephone' => '01 42 35 67 89',
            'actif' => true,
        ]);

        // Créer l'administrateur
        User::firstOrCreate([
            'email' => 'admin@drivncook.fr'
        ], [
            'name' => 'Administrateur DrivnCook',
            'password' => Hash::make('admin123'),
            'type' => 'admin',
        ]);

        // Créer un franchisé validé
        $franchiseUser = User::firstOrCreate([
            'email' => 'jean.dupont@gmail.com'
        ], [
            'name' => 'Jean Dupont',
            'password' => Hash::make('franchise123'),
            'type' => 'franchise',
        ]);

        Franchise::firstOrCreate([
            'user_id' => $franchiseUser->id
        ], [
            'entrepot_id' => $entrepot->id,
            'nom_entreprise' => 'Burger Express Dupont',
            'numero_franchise' => 'FR0001',
            'date_signature' => now()->subDays(30),
            'droit_entree' => 50000.00,
            'pourcentage_ca' => 4.00,
            'actif' => true,
            'status' => 'approved',
            'validated_at' => now()->subDays(25),
            'validated_by' => 1,
            'notes' => 'Franchise approuvée - Profil excellent',
        ]);

        // Créer un franchisé en attente
        $pendingUser = User::firstOrCreate([
            'email' => 'marie.martin@gmail.com'
        ], [
            'name' => 'Marie Martin',
            'password' => Hash::make('test123'),
            'type' => 'franchise',
        ]);

        Franchise::firstOrCreate([
            'user_id' => $pendingUser->id
        ], [
            'entrepot_id' => $entrepot->id,
            'nom_entreprise' => 'Food Truck Martin',
            'numero_franchise' => 'FR0002',
            'date_signature' => now()->subDays(2),
            'droit_entree' => 50000.00,
            'pourcentage_ca' => 4.00,
            'actif' => false,
            'status' => 'pending',
            'notes' => 'Inscription automatique - Souhaite développer le concept de food truck éco-responsable',
        ]);

        // Créer quelques camions de test
        $camions = [
            [
                'immatriculation' => 'AA-123-BB',
                'marque' => 'Renault',
                'modele' => 'Master Food Truck',
                'annee' => 2022,
                'couleur' => 'Blanc',
                'numero_chassis' => 'VF1MA000052123456',
                'franchise_id' => 1,
                'statut' => 'en_mission',
                'emplacement_actuel' => 'Place de la République, Paris 11ème',
                'date_derniere_revision' => now()->subMonths(3),
                'date_prochaine_revision' => now()->addMonths(3),
                'notes' => 'Camion principal de la franchise Dupont'
            ],
            [
                'immatriculation' => 'CC-456-DD',
                'marque' => 'Iveco',
                'modele' => 'Daily Food Truck',
                'annee' => 2023,
                'couleur' => 'Rouge',
                'numero_chassis' => 'ZCFC450A152654321',
                'franchise_id' => null,
                'statut' => 'disponible',
                'emplacement_actuel' => 'Entrepôt Central Paris',
                'date_derniere_revision' => now()->subMonth(),
                'date_prochaine_revision' => now()->addMonths(5),
                'notes' => 'Nouveau camion prêt pour assignation'
            ],
            [
                'immatriculation' => 'EE-789-FF',
                'marque' => 'Mercedes',
                'modele' => 'Sprinter Food Truck',
                'annee' => 2021,
                'couleur' => 'Bleu',
                'numero_chassis' => 'WDB9066331R123789',
                'franchise_id' => null,
                'statut' => 'maintenance',
                'emplacement_actuel' => 'Garage DrivnCook Maintenance',
                'date_derniere_revision' => now()->subDays(5),
                'date_prochaine_revision' => now()->addDays(10),
                'notes' => 'En réparation - Problème de réfrigération'
            ]
        ];

        foreach ($camions as $camionData) {
            Camion::firstOrCreate([
                'immatriculation' => $camionData['immatriculation']
            ], $camionData);
        }
    }
}
