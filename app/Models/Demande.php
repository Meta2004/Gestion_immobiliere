<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Demande extends Model
{

    use HasFactory;
    protected $fillable = [
        'client_id',
        'bien_id',
        'message',
        'statut',
    ];

    // Une demande est assignée à un agent
    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    // Une demande appartient à un client
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');      
    }

    // Une demande appartient à un bien
    public function bien()
    {  
            return $this->belongsTo(Bien::class, 'bien_id');
    }

    // Une demande peut générer une transaction
    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }

    // Une demande peut avoir une visite
    public function visite()
    {
        return $this->hasOne(Visite::class);
    }
}