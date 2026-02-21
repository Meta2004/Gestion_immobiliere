<?php
namespace App\Policies;

use App\Models\User;
use App\Models\Bien;
use App\Models\Transaction;
use App\Models\Demande;

class AgentPolicy
{
    // L'agent ne peut pas créer/modifier/supprimer des biens
    public function manageBien(User $user)
    {
        return false;
    }

    // L'agent peut voir les biens
    public function viewBien(User $user)
    {
        return $user->role === 'agent';
    }

    // L'agent peut créer des transactions
    public function createTransaction(User $user)
    {
        return $user->role === 'agent';
    }

    // L'agent ne peut pas supprimer/modifier une transaction
    public function deleteTransaction(User $user, Transaction $transaction)
    {
        return false;
    }

    public function updateTransaction(User $user, Transaction $transaction)
    {
        return false;
    }

    // L'agent peut gérer les demandes
    public function manageDemande(User $user)
    {
        return $user->role === 'agent';
    }

    // L'agent peut voir les clients et leur historique
    public function viewClient(User $user)
    {
        return $user->role === 'agent';
    }

    // L'agent ne peut pas gérer les utilisateurs ou rôles
    public function manageUser(User $user)
    {
        return false;
    }

    // L'agent ne peut pas accéder aux stats globales
    public function viewGlobalStats(User $user)
    {
        return false;
    }

    // L'agent peut voir ses stats personnelles
    public function viewPersonalStats(User $user)
    {
        return $user->role === 'agent';
    }
}
