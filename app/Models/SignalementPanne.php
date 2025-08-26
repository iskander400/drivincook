<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SignalementPanne extends Model
{
    use HasFactory;

    protected $fillable = [
        'camion_id',
        'franchise_id',
        'type_panne',
        'description',
        'urgence',
        'statut',
        'commentaire_admin',
        'date_resolution',
    ];

    protected $casts = [
        'date_resolution' => 'datetime',
    ];

    public function camion()
    {
        return $this->belongsTo(Camion::class);
    }

    public function franchise()
    {
        return $this->belongsTo(Franchise::class);
    }

    public function isUrgent()
    {
        return in_array($this->urgence, ['haute', 'critique']);
    }

    public function isResolu()
    {
        return $this->statut === 'resolu';
    }
}
