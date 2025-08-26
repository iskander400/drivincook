<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evenement extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'type_evenement',
        'statut',
        'date_debut',
        'date_fin',
        'lieu',
        'adresse_complete',
        'camion_id',
        'entrepot_id',
        'prix',
        'places_disponibles',
        'inscriptions_count',
        'inscription_requise',
        'inscription_ouverte',
        'limite_inscription',
        'produits_concernes',
        'reduction_pourcentage',
        'reduction_montant',
        'conditions',
        'informations_pratiques',
        'image_evenement',
        'notification_envoyee',
        'rappel_envoye',
        'created_by'
    ];

    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
        'limite_inscription' => 'datetime',
        'produits_concernes' => 'array',
        'prix' => 'decimal:2',
        'reduction_pourcentage' => 'decimal:2',
        'reduction_montant' => 'decimal:2',
        'inscription_requise' => 'boolean',
        'inscription_ouverte' => 'boolean',
        'notification_envoyee' => 'boolean',
        'rappel_envoye' => 'boolean',
    ];

    /**
     * Relations
     */
    public function camion(): BelongsTo
    {
        return $this->belongsTo(Camion::class);
    }

    public function entrepot(): BelongsTo
    {
        return $this->belongsTo(Entrepot::class);
    }

    public function createur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function inscriptions(): HasMany
    {
        return $this->hasMany(InscriptionEvenement::class);
    }

    public function inscriptionsConfirmees(): HasMany
    {
        return $this->hasMany(InscriptionEvenement::class)
                    ->where('statut_inscription', 'confirmee');
    }

    /**
     * Scopes
     */
    public function scopeActifs($query)
    {
        return $query->whereIn('statut', ['planifie', 'en_cours']);
    }

    public function scopePublics($query)
    {
        return $query->whereNotIn('statut', ['annule']);
    }

    public function scopeAvecInscriptionsOuvertes($query)
    {
        return $query->where('inscription_ouverte', true)
                    ->where(function ($query) {
                        $query->whereNull('limite_inscription')
                              ->orWhere('limite_inscription', '>', now());
                    });
    }

    public function scopeParType($query, $type)
    {
        return $query->where('type_evenement', $type);
    }

    /**
     * Accesseurs et mutateurs
     */
    public function getTypeEvenementLibelleAttribute()
    {
        return match($this->type_evenement) {
            'degustation' => 'Dégustation',
            'achat_avantageux' => 'Achat avantageux',
            'animation' => 'Animation',
            default => $this->type_evenement
        };
    }

    public function getStatutLibelleAttribute()
    {
        return match($this->statut) {
            'planifie' => 'Planifié',
            'en_cours' => 'En cours',
            'termine' => 'Terminé',
            'annule' => 'Annulé',
            default => $this->statut
        };
    }

    public function getPlacesRestantesAttribute()
    {
        if (!$this->places_disponibles) {
            return null;
        }
        return max(0, $this->places_disponibles - $this->inscriptions_count);
    }

    public function getEstCompletAttribute()
    {
        return $this->places_disponibles && $this->inscriptions_count >= $this->places_disponibles;
    }

    public function getPeutSInscrireAttribute()
    {
        return $this->inscription_ouverte &&
               !$this->est_complet &&
               $this->statut === 'planifie' &&
               (!$this->limite_inscription || $this->limite_inscription > now());
    }

    /**
     * Méthodes métier
     */
    public function incrementerInscriptions()
    {
        $this->increment('inscriptions_count');
    }

    public function decrementerInscriptions()
    {
        $this->decrement('inscriptions_count');
    }

    public function peutEtreModifie()
    {
        return !in_array($this->statut, ['termine', 'annule']);
    }

    public function marquerNotificationEnvoyee()
    {
        $this->update(['notification_envoyee' => true]);
    }

    public function marquerRappelEnvoye()
    {
        $this->update(['rappel_envoye' => true]);
    }
}
