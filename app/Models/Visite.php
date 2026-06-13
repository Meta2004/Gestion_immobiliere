<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visite extends Model
{
    use HasFactory;

    protected $table = 'visites';

    protected $fillable = [
        'demande_id',
        'client_id',
        'agent_id',
        'bien_id',
        'date_visite',
        'statut',
        'remarques',
    ];

    protected $casts = [
        'date_visite' => 'datetime',
    ];

    protected $appends = [
        'rapport',
    ];

    public function getRapportAttribute()
    {
        return $this->remarques;
    }

    public function demande()
    {
        return $this->belongsTo(Demande::class);
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function bien()
    {
        return $this->belongsTo(Bien::class);
    }
}
