<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    protected $fillable = [
        'entrepot_id',
        'produit_id',
        'quantite_disponible',
        'seuil_alerte',
    ];

    public function entrepot()
    {
        return $this->belongsTo(Entrepot::class);
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }

    public function isEnAlerte()
    {
        return $this->quantite_disponible <= $this->seuil_alerte;
    }
}