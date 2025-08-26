<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Entrepot;
use App\Models\Franchise;
use App\Models\Camion;
use App\Models\Produit;
use App\Models\Stock;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Créer un admin
        $admin = User::create([
            'name' => 'Administrateur DrivnCook',
            'email' => 'admin@drivncook.fr',
            'password' => Hash::make('admin123'),
            'type' => 'admin',
        ]);

        // Créer des entrepôts
        $entrepots = [
            [
                'nom' => 'Entrepôt Paris Est',
                'adresse' => '123 Avenue de la République',
                'ville' => 'Paris',
                'code_postal' => '75011',
                'telephone' => '01 42 12 34 56'
            ],
            [
                'nom' => 'Entrepôt Paris Ouest',
                'adresse' => '456 Rue de la Paix',
                'ville' => 'Boulogne-Billancourt',
                'code_postal' => '92100',
                'telephone' => '01 41 12 34 56'
            ],
            [
                'nom' => 'Entrepôt Paris Nord',
                'adresse' => '789 Boulevard Saint-Denis',
                'ville' => 'Saint-Denis',
                'code_postal' => '93200',
                'telephone' => '01 49 12 34 56'
            ],
            [
                'nom' => 'Entrepôt Paris Sud',
                'adresse' => '321 Avenue du Général Leclerc',
                'ville' => 'Cachan',
                'code_postal' => '94230',
                'telephone' => '01 45 12 34 56'
            ]
        ];

        foreach ($entrepots as $entrepotData) {
            Entrepot::create($entrepotData);
        }

        // Créer des franchisés
        $franchises_data = [
            [
                'name' => 'Jean Dupont',
                'email' => 'jean.dupont@gmail.com',
                'nom_entreprise' => 'Dupont Food Truck',
                'entrepot_id' => 1,
            ],
            [
                'name' => 'Marie Martin',
                'email' => 'marie.martin@gmail.com',
                'nom_entreprise' => 'Martin Cuisine Mobile',
                'entrepot_id' => 2,
            ],
            [
                'name' => 'Pierre Durand',
                'email' => 'pierre.durand@gmail.com',
                'nom_entreprise' => 'Durand Street Food',
                'entrepot_id' => 1,
            ]
        ];

        foreach ($franchises_data as $index => $franchiseData) {
            $user = User::create([
                'name' => $franchiseData['name'],
                'email' => $franchiseData['email'],
                'password' => Hash::make('franchise123'),
                'type' => 'franchise',
            ]);

            $franchise = Franchise::create([
                'user_id' => $user->id,
                'entrepot_id' => $franchiseData['entrepot_id'],
                'nom_entreprise' => $franchiseData['nom_entreprise'],
                'numero_franchise' => 'FR' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'date_signature' => now()->subMonths(rand(1, 12)),
                'droit_entree' => 50000.00,
                'pourcentage_ca' => 4.00,
            ]);
        }

        // Créer des camions
        $camions = [
            ['numero_plaque' => 'DC-001-AA', 'marque' => 'Iveco', 'modele' => 'Daily', 'annee' => 2022, 'franchise_id' => 1],
            ['numero_plaque' => 'DC-002-BB', 'marque' => 'Renault', 'modele' => 'Master', 'annee' => 2021, 'franchise_id' => 2],
            ['numero_plaque' => 'DC-003-CC', 'marque' => 'Mercedes', 'modele' => 'Sprinter', 'annee' => 2023, 'franchise_id' => 3],
            ['numero_plaque' => 'DC-004-DD', 'marque' => 'Ford', 'modele' => 'Transit', 'annee' => 2022, 'statut' => 'disponible'],
            ['numero_plaque' => 'DC-005-EE', 'marque' => 'Iveco', 'modele' => 'Daily', 'annee' => 2021, 'statut' => 'maintenance'],
        ];

        foreach ($camions as $camionData) {
            $camionData['kilometrage'] = rand(5000, 50000);
            $camionData['statut'] = $camionData['statut'] ?? 'attribue';
            $camionData['date_derniere_revision'] = now()->subMonths(rand(1, 6));
            $camionData['date_prochaine_revision'] = now()->addMonths(rand(1, 6));
            Camion::create($camionData);
        }

        // Créer des produits
        $produits = [
            // Ingrédients
            ['nom' => 'Farine de blé T55', 'type' => 'ingredient', 'prix_unitaire' => 1.50, 'unite' => 'kg'],
            ['nom' => 'Huile d\'olive extra vierge', 'type' => 'ingredient', 'prix_unitaire' => 8.50, 'unite' => 'litre'],
            ['nom' => 'Tomates fraîches', 'type' => 'ingredient', 'prix_unitaire' => 3.20, 'unite' => 'kg'],
            ['nom' => 'Mozzarella di Bufala', 'type' => 'ingredient', 'prix_unitaire' => 12.00, 'unite' => 'kg'],
            ['nom' => 'Basilic frais', 'type' => 'ingredient', 'prix_unitaire' => 15.00, 'unite' => 'kg'],
            
            // Plats préparés
            ['nom' => 'Pizza Margherita', 'type' => 'plat_prepare', 'prix_unitaire' => 8.50, 'unite' => 'pièce'],
            ['nom' => 'Burger Gourmet', 'type' => 'plat_prepare', 'prix_unitaire' => 12.00, 'unite' => 'pièce'],
            ['nom' => 'Salade César', 'type' => 'plat_prepare', 'prix_unitaire' => 9.50, 'unite' => 'pièce'],
            ['nom' => 'Croque Monsieur', 'type' => 'plat_prepare', 'prix_unitaire' => 6.50, 'unite' => 'pièce'],
            
            // Boissons
            ['nom' => 'Coca-Cola 33cl', 'type' => 'boisson', 'prix_unitaire' => 2.50, 'unite' => 'pièce'],
            ['nom' => 'Eau Evian 50cl', 'type' => 'boisson', 'prix_unitaire' => 1.50, 'unite' => 'pièce'],
            ['nom' => 'Jus d\'orange pressé', 'type' => 'boisson', 'prix_unitaire' => 3.50, 'unite' => 'pièce'],
        ];

        foreach ($produits as $produitData) {
            $produit = Produit::create($produitData);
            
            // Créer du stock dans chaque entrepôt
            foreach (range(1, 4) as $entrepot_id) {
                Stock::create([
                    'entrepot_id' => $entrepot_id,
                    'produit_id' => $produit->id,
                    'quantite_disponible' => rand(50, 500),
                    'seuil_alerte' => rand(10, 50),
                ]);
            }
        }
    }
}
