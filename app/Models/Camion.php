<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Camion extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'immatriculation',
        'numero_immatriculation',
        'marque',
        'modele',
        'annee',
        'couleur',
        'numero_chassis',
        'kilometrage',
        'capacite_volume',
        'capacite_poids',
        'statut',
        'franchise_id',
        'latitude',
        'longitude',
        'adresse_actuelle',
        'ville_actuelle',
        'code_postal_actuel',
        'en_service',
        'heure_ouverture',
        'heure_fermeture',
        'derniere_position_maj',
        'emplacement_actuel',
        'adresse',
        'equipements',
        'notes',
        'date_derniere_revision',
        'date_prochaine_revision',
    ];

    protected $casts = [
        'date_derniere_revision' => 'date',
        'date_prochaine_revision' => 'date',
        'en_service' => 'boolean',
        'derniere_position_maj' => 'datetime',
    ];

    public function franchise()
    {
        return $this->belongsTo(Franchise::class);
    }

    public function maintenances()
    {
        return $this->hasMany(MaintenanceCamion::class);
    }

    public function signalementsPannes()
    {
        return $this->hasMany(SignalementPanne::class);
    }

    public function isDisponible()
    {
        return $this->statut === 'disponible';
    }

    public function needsMaintenance()
    {
        return $this->date_prochaine_revision && $this->date_prochaine_revision <= now()->addDays(7);
    }

    public function isOpenNow()
    {
        if (!$this->en_service) {
            return false;
        }
        
        $now = now()->format('H:i:s');
        return $now >= $this->heure_ouverture && $now <= $this->heure_fermeture;
    }

    public function getDistanceFrom($latitude, $longitude)
    {
        if (!$this->latitude || !$this->longitude) {
            return null;
        }

        $earthRadius = 6371; // km

        $latFrom = deg2rad($latitude);
        $lonFrom = deg2rad($longitude);
        $latTo = deg2rad($this->latitude);
        $lonTo = deg2rad($this->longitude);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
                          cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));

        return $angle * $earthRadius;
    }

    public function scopeEnService($query)
    {
        return $query->where('en_service', true);
    }

    public function scopeOuvert($query)
    {
        $now = now()->format('H:i:s');
        return $query->where('en_service', true)
                    ->where('heure_ouverture', '<=', $now)
                    ->where('heure_fermeture', '>=', $now);
    }

    public function scopeProches($query, $latitude, $longitude, $radius = 10)
    {
        return $query->selectRaw('
                *, 
                (6371 * acos(cos(radians(?)) 
                * cos(radians(latitude)) 
                * cos(radians(longitude) - radians(?)) 
                + sin(radians(?)) 
                * sin(radians(latitude)))) AS distance', 
                [$latitude, $longitude, $latitude]
            )
            ->having('distance', '<=', $radius)
            ->orderBy('distance');
    }
}