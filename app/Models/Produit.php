<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'reference',
        'description',
        'image',
        'categorie',
        'prix_unitaire',
        'unite_mesure',
        'actif',
    ];

    protected $casts = [
        'prix_unitaire' => 'decimal:2',
        'actif' => 'boolean',
    ];

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function commandeDetails()
    {
        return $this->hasMany(CommandeDetail::class);
    }

    public function plats()
    {
        return $this->belongsToMany(Plat::class, 'plat_produit')
                    ->withPivot('quantite_requise')
                    ->withTimestamps();
    }

    // Accesseurs pour les prix franchise et libre
    public function getPrixFranchiseAttribute()
    {
        // Prix franchisé avec 20% de réduction sur le prix unitaire
        return $this->prix_unitaire * 0.8;
    }

    public function getPrixLibreAttribute()
    {
        // Prix libre = prix unitaire normal
        return $this->prix_unitaire;
    }
}