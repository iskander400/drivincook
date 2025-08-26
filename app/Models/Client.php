<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Client extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'prenom',
        'nom', 
        'email',
        'password',
        'telephone',
        'date_naissance',
        'genre',
        'adresse',
        'ville',
        'code_postal',
        'pays',
        'langue_preference',
        'newsletter_subscribe',
        'points_fidelite',
        'compte_actif',
        'derniere_connexion',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'date_naissance' => 'date',
        'newsletter_subscribe' => 'boolean',
        'compte_actif' => 'boolean',
        'derniere_connexion' => 'datetime',
        'password' => 'hashed',
    ];

    public function commandesClients()
    {
        return $this->hasMany(CommandeClient::class);
    }

    public function carteFidelite()
    {
        return $this->hasOne(CarteFidelite::class);
    }

    public function getNomCompletAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function ajouterPoints($points)
    {
        $this->points_fidelite += $points;
        $this->save();
        
        // Créer ou mettre à jour la carte de fidélité
        $carte = $this->carteFidelite;
        if (!$carte) {
            $carte = $this->creerCarteFidelite();
        }
        
        $carte->points_accumulated += $points;
        $carte->points_available += $points;
        $carte->save();
    }

    public function utiliserPoints($points)
    {
        if ($this->points_fidelite >= $points) {
            $this->points_fidelite -= $points;
            $this->save();
            
            // Mettre à jour la carte de fidélité
            $carte = $this->carteFidelite;
            if (!$carte) {
                $carte = $this->creerCarteFidelite();
            }
            
            $carte->points_used += $points;
            $carte->points_available -= $points;
            $carte->derniere_utilisation = now();
            $carte->save();
            
            return true;
        }
        
        return false;
    }

    public function retirerPoints($points)
    {
        // Retirer des points (pour annulation/suppression de commande)
        $this->points_fidelite = max(0, $this->points_fidelite - $points);
        $this->save();
        
        // Mettre à jour la carte de fidélité
        $carte = $this->carteFidelite;
        if (!$carte) {
            $carte = $this->creerCarteFidelite();
        }
        
        // Retirer des points cumulés et disponibles
        $carte->points_accumulated = max(0, $carte->points_accumulated - $points);
        $carte->points_available = max(0, $carte->points_available - $points);
        $carte->save();
        
        \Log::info('Points retirés du client', [
            'client_id' => $this->id,
            'points_retires' => $points,
            'nouveau_total' => $this->points_fidelite,
            'raison' => 'retrait_commande'
        ]);
    }

    public function creerCarteFidelite()
    {
        $numeroCarte = 'CF' . str_pad($this->id, 6, '0', STR_PAD_LEFT) . strtoupper(substr(md5($this->email), 0, 4));
        
        $pointsActuels = $this->points_fidelite ?? 0;
        
        $carte = CarteFidelite::create([
            'client_id' => $this->id,
            'numero_carte' => $numeroCarte,
            'points_accumulated' => $pointsActuels,
            'points_used' => 0,
            'points_available' => $pointsActuels,
            'niveau' => 'bronze',
            'date_activation' => now(),
            'date_expiration' => now()->addYears(2),
            'active' => true,
            'derniere_utilisation' => null
        ]);
        
        \Log::info('Carte de fidélité créée', [
            'client_id' => $this->id,
            'numero_carte' => $numeroCarte,
            'points_initiaux' => $pointsActuels
        ]);
        
        return $carte;
    }

    public function getOuCreerCarteFidelite()
    {
        $carte = $this->carteFidelite;
        if (!$carte) {
            $carte = $this->creerCarteFidelite();
        }
        return $carte;
    }
}
