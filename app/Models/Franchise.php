<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Franchise extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'entrepot_id',
        'nom_entreprise',
        'numero_franchise',
        'nom_contact',
        'prenom_contact',
        'email',
        'telephone',
        'adresse',
        'code_postal',
        'ville',
        'siret',
        'tva_intracommunautaire',
        'logo',
        'description',
        'site_web',
        'facebook',
        'instagram',
        'horaires_ouverture',
        'droit_entree',
        'date_signature',
        'pourcentage_ca',
        'actif',
        'notes',
        'status',
        'validated_at',
        'validated_by',
        'rejection_reason',
    ];

    protected $casts = [
        'droit_entree' => 'decimal:2',
        'pourcentage_ca' => 'decimal:2',
        'date_signature' => 'date',
        'actif' => 'boolean',
        'validated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function entrepot()
    {
        return $this->belongsTo(Entrepot::class);
    }

    public function camions()
    {
        return $this->hasMany(Camion::class);
    }

    public function commandes()
    {
        return $this->hasMany(Commande::class);
    }

    public function ventes()
    {
        return $this->hasMany(Vente::class);
    }

    public function signalementsPannes()
    {
        return $this->hasMany(SignalementPanne::class);
    }

    public function generateNumeroFranchise()
    {
        $lastFranchise = static::orderBy('id', 'desc')->first();
        $nextNumber = $lastFranchise ? (int)substr($lastFranchise->numero_franchise, 2) + 1 : 1;
        return 'FR' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function validator()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isApproved()
    {
        return $this->status === 'approved';
    }

    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    public function approve($validatedBy)
    {
        $this->update([
            'status' => 'approved',
            'actif' => true,
            'validated_at' => now(),
            'validated_by' => $validatedBy,
        ]);
    }

    public function reject($validatedBy, $reason = null)
    {
        $this->update([
            'status' => 'rejected',
            'actif' => false,
            'validated_at' => now(),
            'validated_by' => $validatedBy,
            'rejection_reason' => $reason,
        ]);
    }
}