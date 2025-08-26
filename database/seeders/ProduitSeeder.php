<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Produit;

class ProduitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $produits = [
            // Plats principaux
            [
                'nom' => 'Burger DrivnCook Classic',
                'reference' => 'BURG001',
                'description' => 'Notre burger signature avec steak haché, fromage, salade, tomates et sauce spéciale',
                'categorie' => 'plat',
                'prix_unitaire' => 12.90,
                'unite_mesure' => 'pièce',
                'actif' => true,
            ],
            [
                'nom' => 'Sandwich Poulet Crispy',
                'reference' => 'SAND001',
                'description' => 'Filet de poulet pané croustillant, salade iceberg, tomates et mayonnaise',
                'categorie' => 'plat',
                'prix_unitaire' => 11.50,
                'unite_mesure' => 'pièce',
                'actif' => true,
            ],
            [
                'nom' => 'Hot-Dog Gourmet',
                'reference' => 'HOTD001',
                'description' => 'Saucisse de Strasbourg, pain brioché, cornichons, oignons frits et moutarde',
                'categorie' => 'plat',
                'prix_unitaire' => 9.90,
                'unite_mesure' => 'pièce',
                'actif' => true,
            ],

            // Entrées
            [
                'nom' => 'Frites Maison',
                'reference' => 'FRIT001',
                'description' => 'Frites fraîches coupées maison, cuites dans l\'huile végétale',
                'categorie' => 'entree',
                'prix_unitaire' => 4.50,
                'unite_mesure' => 'pièce',
                'actif' => true,
            ],
            [
                'nom' => 'Nuggets de Poulet',
                'reference' => 'NUGG001',
                'description' => 'Morceaux de filet de poulet panés, servis par 6 ou 10 pièces',
                'categorie' => 'entree',
                'prix_unitaire' => 7.90,
                'unite_mesure' => 'pièce',
                'actif' => true,
            ],
            [
                'nom' => 'Salade César',
                'reference' => 'SALA001',
                'description' => 'Salade romaine, croûtons, parmesan, poulet grillé et sauce César',
                'categorie' => 'entree',
                'prix_unitaire' => 8.90,
                'unite_mesure' => 'pièce',
                'actif' => true,
            ],

            // Desserts
            [
                'nom' => 'Muffin Chocolat',
                'reference' => 'MUFF001',
                'description' => 'Muffin moelleux aux pépites de chocolat noir',
                'categorie' => 'dessert',
                'prix_unitaire' => 3.50,
                'unite_mesure' => 'pièce',
                'actif' => true,
            ],
            [
                'nom' => 'Cookie Triple Chocolat',
                'reference' => 'COOK001',
                'description' => 'Cookie avec chocolat noir, chocolat blanc et pépites de chocolat au lait',
                'categorie' => 'dessert',
                'prix_unitaire' => 2.90,
                'unite_mesure' => 'pièce',
                'actif' => true,
            ],

            // Boissons
            [
                'nom' => 'Coca-Cola',
                'reference' => 'COCA001',
                'description' => 'Boisson gazeuse au cola - 33cl',
                'categorie' => 'boisson',
                'prix_unitaire' => 2.50,
                'unite_mesure' => 'pièce',
                'actif' => true,
            ],
            [
                'nom' => 'Eau Plate Evian',
                'reference' => 'EAUP001',
                'description' => 'Eau minérale naturelle - 50cl',
                'categorie' => 'boisson',
                'prix_unitaire' => 2.00,
                'unite_mesure' => 'pièce',
                'actif' => true,
            ],
            [
                'nom' => 'Jus d\'Orange Pressé',
                'reference' => 'JUSO001',
                'description' => 'Jus d\'orange fraîchement pressé - 25cl',
                'categorie' => 'boisson',
                'prix_unitaire' => 3.90,
                'unite_mesure' => 'pièce',
                'actif' => true,
            ],

            // Ingrédients
            [
                'nom' => 'Steak Haché Bœuf',
                'reference' => 'STHB001',
                'description' => 'Steak haché pur bœuf 15% matière grasse - 125g',
                'categorie' => 'ingredient',
                'prix_unitaire' => 3.20,
                'unite_mesure' => 'pièce',
                'actif' => true,
            ],
            [
                'nom' => 'Pain Burger Brioche',
                'reference' => 'PAIN001',
                'description' => 'Pain à burger brioché avec graines de sésame',
                'categorie' => 'ingredient',
                'prix_unitaire' => 0.80,
                'unite_mesure' => 'pièce',
                'actif' => true,
            ],
            [
                'nom' => 'Fromage Cheddar',
                'reference' => 'CHDD001',
                'description' => 'Tranche de fromage cheddar fondu - 20g',
                'categorie' => 'ingredient',
                'prix_unitaire' => 0.45,
                'unite_mesure' => 'pièce',
                'actif' => true,
            ],
            [
                'nom' => 'Salade Iceberg',
                'reference' => 'SALI001',
                'description' => 'Salade iceberg fraîche',
                'categorie' => 'ingredient',
                'prix_unitaire' => 2.50,
                'unite_mesure' => 'kg',
                'actif' => true,
            ],
            [
                'nom' => 'Tomates Fraîches',
                'reference' => 'TOMA001',
                'description' => 'Tomates fraîches de saison',
                'categorie' => 'ingredient',
                'prix_unitaire' => 3.20,
                'unite_mesure' => 'kg',
                'actif' => true,
            ],
        ];

        foreach ($produits as $produitData) {
            Produit::firstOrCreate(
                ['reference' => $produitData['reference']],
                $produitData
            );
        }
    }
}