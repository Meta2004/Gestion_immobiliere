<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'bien_id',
        'client_id',
        'agent_id',
        'type',
        'montant',
        'commission_agence',
        'documents',
        'date_transaction',
    ];

    protected $casts = [
        'date_transaction' => 'datetime',
        'documents' => 'array',
    ];

    // Une transaction appartient à un bien
    public function bien()
    {
        return $this->belongsTo(Bien::class, 'bien_id');
    }

    // Une transaction appartient à un client
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    // Une transaction appartient à un agent
    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }


}
