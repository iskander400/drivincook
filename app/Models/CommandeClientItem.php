<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommandeClientItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'commande_client_id',
        'plat_id',
        'quantite',
        'prix_unitaire',
        'prix_total',
        'notes_speciales',
        'options',
    ];

    protected $casts = [
        'prix_unitaire' => 'decimal:2',
        'prix_total' => 'decimal:2',
        'quantite' => 'integer',
        'options' => 'array',
    ];

    // Relations
    public function commandeClient()
    {
        return $this->belongsTo(CommandeClient::class);
    }

    public function plat()
    {
        return $this->belongsTo(Plat::class);
    }

    // Méthodes utilitaires
    public function calculerPrixTotal()
    {
        return $this->prix_unitaire * $this->quantite;
    }
}