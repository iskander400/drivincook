<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceCamion extends Model
{
    use HasFactory;

    protected $fillable = [
        'camion_id',
        'type',
        'date_intervention',
        'description',
        'cout',
        'garage',
        'kilometrage_intervention',
        'statut',
    ];

    protected $casts = [
        'date_intervention' => 'date',
        'cout' => 'decimal:2',
    ];

    public function camion()
    {
        return $this->belongsTo(Camion::class);
    }
}