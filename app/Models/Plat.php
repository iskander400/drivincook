<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plat extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_id',
        'nom_fr',
        'nom_en', 
        'nom_es',
        'description_fr',
        'description_en',
        'description_es',
        'ingredients_fr',
        'ingredients_en',
        'ingredients_es',
        'prix',
        'type_plat',
        'image_url',
        'temps_preparation',
        'allergenes',
        'vegetarien',
        'vegan',
        'sans_gluten',
        'disponible',
        'populaire',
        'calories',
        'ordre',
    ];

    protected $casts = [
        'prix' => 'decimal:2',
        'vegetarien' => 'boolean',
        'vegan' => 'boolean',
        'sans_gluten' => 'boolean',
        'disponible' => 'boolean',
        'populaire' => 'boolean',
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function commandeItems()
    {
        return $this->hasMany(CommandeItem::class);
    }

    public function produits()
    {
        return $this->belongsToMany(Produit::class, 'plat_produit')
                    ->withPivot('quantite_requise')
                    ->withTimestamps();
    }

    public function getNom($langue = 'fr')
    {
        return $this->{"nom_$langue"} ?? $this->nom_fr;
    }

    public function getDescription($langue = 'fr')
    {
        return $this->{"description_$langue"} ?? $this->description_fr;
    }

    public function getIngredients($langue = 'fr')
    {
        return $this->{"ingredients_$langue"} ?? $this->ingredients_fr;
    }

    public function scopeDisponible($query)
    {
        return $query->where('disponible', true);
    }

    public function scopePopulaire($query)
    {
        return $query->where('populaire', true);
    }

    public function scopeVegetarien($query)
    {
        return $query->where('vegetarien', true);
    }

    public function scopeVegan($query)
    {
        return $query->where('vegan', true);
    }

    public function scopeSansGluten($query)
    {
        return $query->where('sans_gluten', true);
    }

    public function getPrixFormatAttribute()
    {
        return number_format($this->prix, 2, ',', ' ') . ' €';
    }

    public function getTempsPreparationFormatAttribute()
    {
        if (!$this->temps_preparation) return null;
        return $this->temps_preparation . ' min';
    }

    /**
     * Vérifie si le plat peut être préparé selon le stock disponible d'une franchise
     */
    public function estDisponiblePourFranchise($franchise)
    {
        if (!$franchise || !$franchise->entrepot_id) {
            return false;
        }

        foreach ($this->produits as $produit) {
            $stock = Stock::where('entrepot_id', $franchise->entrepot_id)
                          ->where('produit_id', $produit->id)
                          ->first();

            $quantiteRequise = $produit->pivot->quantite_requise;
            
            if (!$stock || $stock->quantite_disponible < $quantiteRequise) {
                return false;
            }
        }

        return true;
    }

    /**
     * Scope pour filtrer les plats selon le stock d'une franchise
     */
    public function scopeDisponiblePourFranchise($query, $franchise)
    {
        if (!$franchise || !$franchise->entrepot_id) {
            return $query->whereRaw('1 = 0'); // Aucun résultat si pas de franchise
        }

        return $query->whereHas('produits', function ($query) use ($franchise) {
            $query->whereHas('stocks', function ($stockQuery) use ($franchise) {
                $stockQuery->where('entrepot_id', $franchise->entrepot_id)
                          ->whereRaw('stocks.quantite_disponible >= plat_produit.quantite_requise');
            });
        });
    }
}
