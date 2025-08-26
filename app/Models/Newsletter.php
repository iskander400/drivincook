<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Newsletter extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'sujet',
        'contenu_html',
        'contenu_text',
        'type_campagne',
        'statut',
        'date_planifiee',
        'date_envoyee',
        'destinataires_count',
        'envoyes_count',
        'erreurs_count',
        'template_utilise',
        'metadonnees'
    ];

    protected $casts = [
        'date_planifiee' => 'datetime',
        'date_envoyee' => 'datetime',
        'metadonnees' => 'json'
    ];

    protected $attributes = [
        'statut' => 'brouillon',
        'type_campagne' => 'newsletter_mensuelle'
    ];

    // Relations
    public function envois()
    {
        return $this->hasMany(NewsletterEnvoi::class);
    }

    // Scopes
    public function scopeEnvoyees($query)
    {
        return $query->where('statut', 'envoyee');
    }

    public function scopePlannifiees($query)
    {
        return $query->where('statut', 'plannifiee');
    }

    public function scopeMensuelles($query)
    {
        return $query->where('type_campagne', 'newsletter_mensuelle');
    }

    // Méthodes
    public function estEnvoyee()
    {
        return $this->statut === 'envoyee';
    }

    public function estPlanifiee()
    {
        return $this->statut === 'plannifiee';
    }

    public function peutEtreModifiee()
    {
        return in_array($this->statut, ['brouillon', 'plannifiee']);
    }

    public function marquerCommeEnvoyee()
    {
        $this->update([
            'statut' => 'envoyee',
            'date_envoyee' => now()
        ]);
    }

    public function incrementerEnvoyes()
    {
        $this->increment('envoyes_count');
    }

    public function incrementerErreurs()
    {
        $this->increment('erreurs_count');
    }

    public function getTauxEnvoiAttribute()
    {
        if ($this->destinataires_count == 0) {
            return 0;
        }
        
        return round(($this->envoyes_count / $this->destinataires_count) * 100, 2);
    }

    public function getTauxErreurAttribute()
    {
        if ($this->destinataires_count == 0) {
            return 0;
        }
        
        return round(($this->erreurs_count / $this->destinataires_count) * 100, 2);
    }
}