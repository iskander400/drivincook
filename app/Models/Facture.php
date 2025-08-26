<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Facture extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_facture',
        'franchise_id',
        'type',
        'commande_id',
        'mois',
        'annee',
        'ca_base',
        'pourcentage_redevance',
        'montant_ht',
        'montant_tva',
        'montant_ttc',
        'statut',
        'date_facture',
        'date_echeance',
        'date_paiement',
        'mode_paiement',
        'reference_paiement',
        'mode_livraison',
        'adresse_livraison',
        'notes',
    ];

    protected $casts = [
        'ca_base' => 'decimal:2',
        'pourcentage_redevance' => 'decimal:2',
        'montant_ht' => 'decimal:2',
        'montant_tva' => 'decimal:2',
        'montant_ttc' => 'decimal:2',
        'date_facture' => 'date',
        'date_echeance' => 'date',
        'date_paiement' => 'date',
    ];

    // Relations
    public function franchise()
    {
        return $this->belongsTo(Franchise::class);
    }

    public function commande()
    {
        return $this->belongsTo(Commande::class);
    }

    // Méthodes utilitaires
    public function generateNumeroFacture()
    {
        $prefix = $this->type === 'commande' ? 'FC' : 'FR'; // FC = Facture Commande, FR = Facture Redevance
        $date = now()->format('Ymd');
        $lastFacture = static::where('type', $this->type)
            ->whereDate('created_at', now())
            ->orderBy('id', 'desc')
            ->first();
        
        $nextNumber = $lastFacture ? (int)substr($lastFacture->numero_facture, -4) + 1 : 1;
        return $prefix . $date . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function isEnRetard()
    {
        return $this->statut === 'en_attente' && $this->date_echeance < now()->toDateString();
    }

    public function marquerPayee($modePaiement, $referencePaiement = null)
    {
        $this->update([
            'statut' => 'payee',
            'date_paiement' => now(),
            'mode_paiement' => $modePaiement,
            'reference_paiement' => $referencePaiement,
        ]);
    }

    public function calculerTVA($tauxTVA = 20.0)
    {
        $this->montant_tva = ($this->montant_ht * $tauxTVA) / 100;
        $this->montant_ttc = $this->montant_ht + $this->montant_tva;
        return $this;
    }

    // Scope pour filtrer par statut
    public function scopeEnAttente($query)
    {
        return $query->where('statut', 'en_attente');
    }

    public function scopePayees($query)
    {
        return $query->where('statut', 'payee');
    }

    public function scopeEnRetard($query)
    {
        return $query->where('statut', 'en_attente')
                    ->where('date_echeance', '<', now()->toDateString());
    }

    // Méthodes statiques pour créer des factures
    public static function creerFactureCommande(Commande $commande)
    {
        $facture = new static();
        $facture->franchise_id = $commande->franchise_id;
        $facture->type = 'commande';
        $facture->commande_id = $commande->id;
        $facture->numero_facture = $facture->generateNumeroFacture();
        $facture->montant_ht = $commande->montant_total; // Supposons HT pour simplifier
        $facture->calculerTVA();
        $facture->date_facture = now();
        $facture->date_echeance = now()->addDays(30); // 30 jours pour payer
        $facture->statut = 'en_attente';
        
        // Adresse de livraison par défaut = adresse du camion
        $facture->mode_livraison = 'livraison_camion';
        if ($commande->franchise->camions->isNotEmpty()) {
            $camion = $commande->franchise->camions->first();
            $facture->adresse_livraison = $camion->adresse ?? $commande->franchise->adresse;
        }
        
        $facture->save();
        return $facture;
    }

    public static function creerFactureRedevance(Franchise $franchise, $mois, $annee, $caTotal)
    {
        $pourcentageRedevance = 4.0; // 4%
        $montantHT = ($caTotal * $pourcentageRedevance) / 100;
        
        $facture = new static();
        $facture->franchise_id = $franchise->id;
        $facture->type = 'redevance';
        $facture->mois = $mois;
        $facture->annee = $annee;
        $facture->ca_base = $caTotal;
        $facture->pourcentage_redevance = $pourcentageRedevance;
        $facture->numero_facture = $facture->generateNumeroFacture();
        $facture->montant_ht = $montantHT;
        // Les redevances sont exonérées de TVA
        $facture->montant_tva = 0;
        $facture->montant_ttc = $montantHT;
        $facture->date_facture = now();
        $facture->date_echeance = Carbon::create($annee, $mois)->endOfMonth(); // Fin du mois de la redevance
        $facture->statut = 'en_attente';
        
        $facture->save();
        return $facture;
    }
}