<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bien extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'prix',
        'type',
        'localisation',
        'statut',
        'image',
        'user_id',
    ];

    // Un bien appartient à un agent
    public function agent()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    // Un bien peut avoir plusieurs demandes
    public function demandes()
    {
        return $this->hasMany(Demande::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}