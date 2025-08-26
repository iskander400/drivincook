<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_ticket',
        'franchise_id',
        'sujet',
        'description',
        'statut',
        'priorite',
        'categorie',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function franchise()
    {
        return $this->belongsTo(Franchise::class);
    }

    public function responses()
    {
        return $this->hasMany(TicketResponse::class);
    }

    public function generateNumeroTicket()
    {
        $date = now()->format('Ymd');
        $lastTicket = static::whereDate('created_at', now())->orderBy('id', 'desc')->first();
        $nextNumber = $lastTicket ? (int)substr($lastTicket->numero_ticket, -4) + 1 : 1;
        return 'TKT' . $date . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
}