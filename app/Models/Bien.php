<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Bien extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'prix',
        'surface',
        'type',
        'transaction_type',
        'quartier',
        'gps_lat',
        'gps_lng',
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

    public function photos()
    {
        return $this->hasMany(BienPhoto::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function scopeFiltered(Builder $query, Request $request): Builder
    {
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $transaction = $request->input('transaction_type') ?? $request->input('transaction');
        if ($transaction) {
            $query->where('transaction_type', strtolower($transaction));
        }

        if ($request->filled('quartier')) {
            $query->where('quartier', 'like', '%'.$request->quartier.'%');
        }

        if ($request->filled('price_min')) {
            $query->where('prix', '>=', $request->price_min);
        }

        if ($request->filled('price_max')) {
            $query->where('prix', '<=', $request->price_max);
        }

        if ($request->filled('surface_min')) {
            $query->where('surface', '>=', $request->surface_min);
        }

        if ($request->filled('surface_max')) {
            $query->where('surface', '<=', $request->surface_max);
        }

        return $query;
    }
}
