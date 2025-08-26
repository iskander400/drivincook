<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vente extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_vente',
        'franchise_id',
        'date_vente',
        'montant_ht',
        'montant_tva',
        'taux_tva',
        'montant_total',
        'client_nom',
        'client_telephone',
        'client_email',
        'mode_paiement',
        'statut',
        'notes',
    ];

    protected $casts = [
        'date_vente' => 'datetime',
        'montant_ht' => 'decimal:2',
        'montant_tva' => 'decimal:2',
        'taux_tva' => 'decimal:2',
        'montant_total' => 'decimal:2',
    ];

    public function franchise()
    {
        return $this->belongsTo(Franchise::class);
    }

    public function details()
    {
        return $this->hasMany(VenteDetail::class);
    }

    public function generateNumeroVente()
    {
        $date = now()->format('Ymd');
        $lastVente = static::whereDate('created_at', now())->orderBy('id', 'desc')->first();
        $nextNumber = $lastVente ? (int)substr($lastVente->numero_vente, -4) + 1 : 1;
        return 'VTE' . $date . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public static function calculateCommission($montant_total, $pourcentage = 4.0)
    {
        return ($montant_total * $pourcentage) / 100;
    }
}