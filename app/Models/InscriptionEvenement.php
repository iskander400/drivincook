<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InscriptionEvenement extends Model
{
    use HasFactory;

    protected $fillable = [
        'evenement_id',
        'client_id',
        'statut_inscription',
        'nombre_personnes',
        'commentaires',
        'besoins_particuliers',
        'notification_rappel_envoye',
        'date_inscription',
        'date_annulation',
        'raison_annulation'
    ];

    protected $casts = [
        'date_inscription' => 'datetime',
        'date_annulation' => 'datetime',
        'notification_rappel_envoye' => 'boolean',
    ];

    /**
     * Relations
     */
    public function evenement(): BelongsTo
    {
        return $this->belongsTo(Evenement::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Scopes
     */
    public function scopeConfirmees($query)
    {
        return $query->where('statut_inscription', 'confirmee');
    }

    public function scopeEnAttente($query)
    {
        return $query->where('statut_inscription', 'en_attente');
    }

    public function scopeAnnulees($query)
    {
        return $query->where('statut_inscription', 'annulee');
    }

    /**
     * Accesseurs
     */
    public function getStatutInscriptionLibelleAttribute()
    {
        return match($this->statut_inscription) {
            'confirmee' => '✅ Confirmée',
            'en_attente' => '⏳ En attente',
            'annulee' => '❌ Annulée',
            default => $this->statut_inscription
        };
    }

    /**
     * Méthodes métier
     */
    public function confirmer()
    {
        $this->update(['statut_inscription' => 'confirmee']);
        $this->evenement->incrementerInscriptions();
    }

    public function annuler($raison = null)
    {
        $this->update([
            'statut_inscription' => 'annulee',
            'date_annulation' => now(),
            'raison_annulation' => $raison
        ]);
        
        if ($this->statut_inscription === 'confirmee') {
            $this->evenement->decrementerInscriptions();
        }
    }

    public function marquerRappelEnvoye()
    {
        $this->update(['notification_rappel_envoye' => true]);
    }

    /**
     * Boot method
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($inscription) {
            $inscription->date_inscription = now();
        });
    }
}
