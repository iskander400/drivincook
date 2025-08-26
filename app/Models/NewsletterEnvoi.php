<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsletterEnvoi extends Model
{
    use HasFactory;

    protected $table = 'newsletter_envois';

    protected $fillable = [
        'newsletter_id',
        'client_id',
        'email_destinataire',
        'statut_envoi',
        'date_envoi',
        'date_ouverture',
        'date_clic',
        'erreur_message',
        'tentatives',
        'token_desabonnement'
    ];

    protected $casts = [
        'date_envoi' => 'datetime',
        'date_ouverture' => 'datetime',
        'date_clic' => 'datetime'
    ];

    protected $attributes = [
        'statut_envoi' => 'en_attente',
        'tentatives' => 0
    ];

    // Relations
    public function newsletter()
    {
        return $this->belongsTo(Newsletter::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // Scopes
    public function scopeEnvoyes($query)
    {
        return $query->where('statut_envoi', 'envoye');
    }

    public function scopeOuverts($query)
    {
        return $query->whereNotNull('date_ouverture');
    }

    public function scopeCliques($query)
    {
        return $query->whereNotNull('date_clic');
    }

    public function scopeErreurs($query)
    {
        return $query->where('statut_envoi', 'erreur');
    }

    // Méthodes
    public function marquerCommeEnvoye()
    {
        $this->update([
            'statut_envoi' => 'envoye',
            'date_envoi' => now()
        ]);
    }

    public function marquerCommeOuvert()
    {
        $this->update([
            'date_ouverture' => now()
        ]);
    }

    public function marquerCommeClique()
    {
        $this->update([
            'date_clic' => now()
        ]);
    }

    public function marquerCommeErreur($message)
    {
        $this->update([
            'statut_envoi' => 'erreur',
            'erreur_message' => $message
        ]);
    }

    public function incrementerTentatives()
    {
        $this->increment('tentatives');
    }

    public function genererTokenDesabonnement()
    {
        $this->token_desabonnement = bin2hex(random_bytes(32));
        $this->save();
        return $this->token_desabonnement;
    }
}