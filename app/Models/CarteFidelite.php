<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarteFidelite extends Model
{
    protected $fillable = [
        'client_id',
        'numero_carte',
        'points_accumulated',
        'points_used',
        'points_available',
        'niveau',
        'date_activation',
        'date_expiration',
        'active',
        'derniere_utilisation'
    ];

    protected $casts = [
        'derniere_utilisation' => 'datetime',
        'date_activation' => 'date',
        'date_expiration' => 'date',
        'points_accumulated' => 'integer',
        'points_used' => 'integer',
        'points_available' => 'integer',
        'active' => 'boolean'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function getPointsDisponiblesAttribute()
    {
        return $this->points_available;
    }

    public function getPointsCumulesAttribute()
    {
        return $this->points_accumulated;
    }

    public function getPointsUtilisesAttribute()
    {
        return $this->points_used;
    }
}
