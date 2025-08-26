<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_commande',
        'franchise_id',
        'entrepot_id',
        'entrepot_retrait_id',
        'statut',
        'montant_total',
        'montant_drivncook',
        'montant_libre',
        'date_commande',
        'date_livraison_prevue',
        'mode_livraison',
        'adresse_livraison',
        'notes',
    ];

    protected $casts = [
        'montant_total' => 'decimal:2',
        'montant_drivncook' => 'decimal:2',
        'montant_libre' => 'decimal:2',
        'date_commande' => 'date',
        'date_livraison_prevue' => 'date',
    ];

    public function franchise()
    {
        return $this->belongsTo(Franchise::class);
    }

    public function entrepot()
    {
        return $this->belongsTo(Entrepot::class);
    }

    public function entrepotRetrait()
    {
        return $this->belongsTo(Entrepot::class, 'entrepot_retrait_id');
    }

    public function details()
    {
        return $this->hasMany(CommandeDetail::class);
    }

    public function facture()
    {
        return $this->hasOne(Facture::class);
    }

    public function generateNumeroCommande()
    {
        $date = now()->format('Ymd');
        $lastCommande = static::whereDate('created_at', now())->orderBy('id', 'desc')->first();
        $nextNumber = $lastCommande ? (int)substr($lastCommande->numero_commande, -4) + 1 : 1;
        return 'CMD' . $date . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function respecteRatio80_20()
    {
        $total = $this->montant_total;
        $ratio_drivncook = ($this->montant_drivncook / $total) * 100;
        return $ratio_drivncook >= 80;
    }
}