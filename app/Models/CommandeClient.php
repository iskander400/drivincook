<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class CommandeClient extends Model
{
    use HasFactory;

    protected static function boot()
    {
        parent::boot();
        
        // Hook lors des mises à jour
        static::updated(function ($commande) {
            $pointsAttribues = $commande->verifierEtAttribuerPointsAvecMiseAJour();
            if ($pointsAttribues > 0) {
                \Log::info('Attribution automatique points via hook updated', [
                    'commande_id' => $commande->id,
                    'points' => $pointsAttribues,
                    'trigger' => 'model_updated_hook'
                ]);
            }
        });
        
        // Hook lors de la sauvegarde (création + modification)
        static::saved(function ($commande) {
            $pointsAttribues = $commande->verifierEtAttribuerPointsAvecMiseAJour();
            if ($pointsAttribues > 0) {
                \Log::info('Attribution automatique points via hook saved', [
                    'commande_id' => $commande->id,
                    'points' => $pointsAttribues,
                    'trigger' => 'model_saved_hook'
                ]);
            }
            
            // Vérifier si la commande a été annulée et retirer les points si nécessaire
            $pointsRetires = $commande->verifierEtRetirerPointsSiAnnulee();
            if ($pointsRetires > 0) {
                \Log::info('Retrait automatique points commande annulée', [
                    'commande_id' => $commande->id,
                    'points_retires' => $pointsRetires,
                    'trigger' => 'model_saved_hook'
                ]);
            }
        });
        
        // Hook lors de la suppression
        static::deleting(function ($commande) {
            $pointsRetires = $commande->retirerPointsFidelite();
            if ($pointsRetires > 0) {
                \Log::info('Retrait automatique points commande supprimée', [
                    'commande_id' => $commande->id,
                    'points_retires' => $pointsRetires,
                    'trigger' => 'model_deleting_hook'
                ]);
            }
        });
    }

    protected $fillable = [
        'numero_commande',
        'client_id',
        'camion_id',
        'statut',
        'type_retrait',
        'date_retrait',
        'heure_retrait',
        'lieu_retrait',
        'montant_total',
        'montant_reduction',
        'montant_final',
        'mode_paiement',
        'statut_paiement',
        'notes_client',
        'notes_interne',
        'points_fidelite_utilises',
        'points_fidelite_gagnes',
        'date_confirmation',
        'date_preparation',
        'date_pret',
        'date_recuperation',
    ];

    protected $attributes = [
        'statut' => 'en_attente',
        'statut_paiement' => 'en_attente',
    ];

    protected $casts = [
        'date_retrait' => 'date',
        'heure_retrait' => 'datetime:H:i',
        'montant_total' => 'decimal:2',
        'montant_reduction' => 'decimal:2',
        'montant_final' => 'decimal:2',
        'points_fidelite_utilises' => 'integer',
        'points_fidelite_gagnes' => 'integer',
        'date_confirmation' => 'datetime',
        'date_preparation' => 'datetime',
        'date_pret' => 'datetime',
        'date_recuperation' => 'datetime',
    ];

    // Relations
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function camion()
    {
        return $this->belongsTo(Camion::class);
    }

    public function items()
    {
        return $this->hasMany(CommandeClientItem::class);
    }

    // Méthodes utilitaires
    public function generateNumeroCommande()
    {
        $date = now()->format('Ymd');
        $lastCommande = static::whereDate('created_at', now())->orderBy('id', 'desc')->first();
        $nextNumber = $lastCommande ? (int)substr($lastCommande->numero_commande, -4) + 1 : 1;
        return 'CLI' . $date . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function getStatutBadgeAttribute()
    {
        $badges = [
            'en_attente' => 'warning',
            'confirmee' => 'info',
            'en_preparation' => 'primary',
            'prete' => 'success',
            'recuperee' => 'success',
            'annulee' => 'danger'
        ];
        return $badges[$this->statut] ?? 'secondary';
    }

    public function getStatutTextAttribute()
    {
        $texts = [
            'en_attente' => 'En attente',
            'confirmee' => 'Confirmée',
            'en_preparation' => 'En préparation',
            'prete' => 'Prête',
            'recuperee' => 'Récupérée',
            'annulee' => 'Annulée'
        ];
        return $texts[$this->statut] ?? $this->statut;
    }

    public function calculerPointsFidelite()
    {
        // Attribution fixe : 5 points par commande
        return 5;
    }

    public function peutEtreAnnulee()
    {
        return in_array($this->statut, ['en_attente', 'confirmee']) && 
               $this->date_retrait->isAfter(now()->addHours(2));
    }

    public function peutEtreModifiee()
    {
        // Le client peut modifier sa commande tant qu'elle n'est pas confirmée
        return $this->statut === 'en_attente';
    }

    public function peutEtreSupprimee()
    {
        // Le client peut supprimer sa commande tant qu'elle n'est pas confirmée
        return $this->statut === 'en_attente';
    }

    public function getStatutsSuivantsAutorises()
    {
        // Définir les transitions autorisées selon le statut actuel
        $transitions = [
            'en_attente' => ['confirmee', 'annulee'],
            'confirmee' => ['en_preparation', 'annulee'],
            'en_preparation' => ['prete'],
            'prete' => ['recuperee'],
            'recuperee' => [], // Statut final
            'annulee' => [] // Statut final
        ];

        return $transitions[$this->statut] ?? [];
    }

    public function peutChangerVers($nouveauStatut)
    {
        return in_array($nouveauStatut, $this->getStatutsSuivantsAutorises());
    }

    public function getProchainStatutObligatoire()
    {
        $prochains = $this->getStatutsSuivantsAutorises();
        // Retourner le statut suivant logique (sans annulation)
        return array_filter($prochains, function($statut) {
            return $statut !== 'annulee';
        });
    }

    public function attribuerPointsFidelite()
    {
        // Recharger depuis la base pour avoir la valeur à jour
        $this->refresh();
        
        // Vérifier si les conditions sont remplies pour attribuer les points
        // La commande doit être confirmée (ou dans un état ultérieur) ET payée ET pas encore de points attribués
        $statutsValides = ['confirmee', 'en_preparation', 'prete', 'recuperee'];
        if (in_array($this->statut, $statutsValides) && $this->statut_paiement === 'paye' && $this->points_fidelite_gagnes == 0) {
            // Attribution fixe : 5 points par commande payée et confirmée
            $pointsAGagner = 5;
            
            // Mettre à jour la commande
            $this->update(['points_fidelite_gagnes' => $pointsAGagner]);
            
            // Ajouter les points au client
            $this->client->ajouterPoints($pointsAGagner);
            
            \Log::info('Points de fidélité attribués', [
                'commande_id' => $this->id,
                'client_id' => $this->client_id,
                'points_gagnes' => $pointsAGagner,
                'montant_commande' => $this->montant_final,
                'attribution_type' => 'fixe_5_points'
            ]);
            
            return $pointsAGagner;
        }
        
        return 0;
    }
    
    public function verifierEtAttribuerPointsAvecMiseAJour()
    {
        // Méthode robuste qui attribue les points ET met à jour les totaux
        $pointsAttribues = $this->attribuerPointsFidelite();
        
        // Si des points ont été attribués ou si on détecte une incohérence, forcer la mise à jour des totaux
        if ($pointsAttribues > 0 || $this->detecterIncohérencePoints()) {
            $this->synchroniserTousLesPoints();
        }
        
        return $pointsAttribues;
    }
    
    private function detecterIncohérencePoints()
    {
        // Vérifier s'il y a une incohérence entre les points des commandes et les totaux du client
        $client = $this->client;
        $totalPointsCommandes = $client->commandesClients()
            ->where('points_fidelite_gagnes', '>', 0)
            ->sum('points_fidelite_gagnes');
        
        return $totalPointsCommandes != $client->points_fidelite;
    }
    
    private function synchroniserTousLesPoints()
    {
        // Recalculer et synchroniser tous les points pour ce client
        $client = $this->client;
        $totalPointsCommandes = $client->commandesClients()
            ->where('points_fidelite_gagnes', '>', 0)
            ->sum('points_fidelite_gagnes');
        
        // Mettre à jour le client
        $client->points_fidelite = $totalPointsCommandes;
        $client->save();
        
        // Mettre à jour la carte fidélité
        $carte = $client->carteFidelite;
        if ($carte) {
            $carte->points_accumulated = $totalPointsCommandes;
            $carte->points_available = $totalPointsCommandes - $carte->points_used;
            $carte->save();
        }
        
        \Log::info('Synchronisation automatique des points', [
            'client_id' => $client->id,
            'total_points_synchronise' => $totalPointsCommandes,
            'trigger' => 'synchronisation_automatique'
        ]);
    }
    
    public function verifierEtRetirerPointsSiAnnulee()
    {
        // Vérifier si la commande vient d'être annulée et avait des points
        if ($this->statut === 'annulee' && $this->points_fidelite_gagnes > 0) {
            return $this->retirerPointsFidelite();
        }
        
        return 0;
    }
    
    public function retirerPointsFidelite()
    {
        // Si la commande avait des points attribués, les retirer
        if ($this->points_fidelite_gagnes > 0) {
            $pointsARetirer = $this->points_fidelite_gagnes;
            
            // Retirer les points du client
            $this->client->retirerPoints($pointsARetirer);
            
            // Remettre les points de la commande à zéro sans déclencher les hooks
            $this->updateQuietly(['points_fidelite_gagnes' => 0]);
            
            \Log::info('Points de fidélité retirés', [
                'commande_id' => $this->id,
                'client_id' => $this->client_id,
                'points_retires' => $pointsARetirer,
                'statut_commande' => $this->statut,
                'raison' => $this->statut === 'annulee' ? 'annulation' : 'suppression'
            ]);
            
            return $pointsARetirer;
        }
        
        return 0;
    }

    public function peutMarquerPaye()
    {
        return $this->mode_paiement === 'especes' && $this->statut_paiement === 'en_attente';
    }
}
