<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Visite;
use Illuminate\Auth\Access\HandlesAuthorization;

class VisitePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any visites.
     */
    public function viewAny(User $user)
    {
        return in_array($user->role, ['admin','agent']);
    }

    /**
     * Determine whether the user can view the visite.
     */
    public function view(User $user, Visite $visite)
    {
        if($user->role === 'admin') return true;
        if($user->role === 'agent') return $visite->agent_id === $user->id;
        if($user->role === 'client') return $visite->client_id === $user->id;
        return false;
    }

    /**
     * Determine whether the user can create visites.
     */
    public function create(User $user)
    {
        return in_array($user->role, ['admin','agent']);
    }

    /**
     * Determine whether the user can update the visite.
     */
    public function update(User $user, Visite $visite)
    {
        if($user->role === 'admin') return true;
        if($user->role === 'agent') return $visite->agent_id === $user->id;
        return false;
    }

    /**
     * Determine whether the user can delete the visite.
     */
    public function delete(User $user, Visite $visite)
    {
        return $this->update($user, $visite);
    }

    public function restore(User $user, Visite $visite)
    {
        return false;
    }

    public function forceDelete(User $user, Visite $visite)
    {
        return false;
    }
}
