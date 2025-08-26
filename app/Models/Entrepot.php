<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entrepot extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'adresse',
        'ville',
        'code_postal',
        'telephone',
        'actif',
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

    public function franchises()
    {
        return $this->hasMany(Franchise::class);
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function commandes()
    {
        return $this->hasMany(Commande::class);
    }
}