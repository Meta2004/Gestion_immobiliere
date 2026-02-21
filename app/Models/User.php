<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'active', // account activation flag
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // scope helpers
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function isActive()
    {
        return $this->active;
    }

    // Un agent possède plusieurs biens
    public function bien()
    {
        return $this->hasMany(Bien::class);
    }

    // Un client fait plusieurs demandes
    public function demandes()
    {
        return $this->hasMany(Demande::class, 'client_id');
    }

    // Transactions où l'utilisateur est client
    public function transactionsAsClient()
    {
        return $this->hasMany(Transaction::class, 'client_id');
    }

    // Transactions où l'utilisateur est agent
    public function transactionsAsAgent()
    {
        return $this->hasMany(Transaction::class, 'agent_id');
    }
}
