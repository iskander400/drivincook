<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'franchise_id',
        'nom_fr',
        'nom_en',
        'nom_es',
        'description_fr',
        'description_en',
        'description_es',
        'image_url',
        'ordre',
        'actif',
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

    public function plats()
    {
        return $this->hasMany(Plat::class)->orderBy('ordre');
    }

    public function platsDisponibles()
    {
        return $this->hasMany(Plat::class)->where('disponible', true)->orderBy('ordre');
    }

    public function franchise()
    {
        return $this->belongsTo(Franchise::class);
    }

    public function getNom($langue = 'fr')
    {
        return $this->{"nom_$langue"} ?? $this->nom_fr;
    }

    public function getDescription($langue = 'fr') 
    {
        return $this->{"description_$langue"} ?? $this->description_fr;
    }

    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    public function scopeOrdonne($query)
    {
        return $query->orderBy('ordre');
    }
}
