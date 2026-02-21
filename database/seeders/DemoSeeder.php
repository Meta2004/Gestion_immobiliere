<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Bien;
use App\Models\Demande;
use App\Models\Transaction;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // ======================
        // ADMIN
        // ======================
        $admin = User::create([
            'name' => 'Admin Immobilier',
            'email' => 'admin@immo.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'active' => true,
        ]);

        // ======================
        // AGENTS
        // ======================
        $agent1 = User::create([
            'name' => 'Agent 1',
            'email' => 'agent1@immo.com',
            'password' => Hash::make('password'),
            'role' => 'agent',
            'active' => true,
        ]);

        $agent2 = User::create([
            'name' => 'Agent 2',
            'email' => 'agent2@immo.com',
            'password' => Hash::make('password'),
            'role' => 'agent',
            'active' => true,
        ]);

        // ======================
        // CLIENTS
        // ======================
        $client1 = User::create([
            'name' => 'Client 1',
            'email' => 'client1@immo.com',
            'password' => Hash::make('password'),
            'role' => 'client',
            'active' => true,
        ]);

        $client2 = User::create([
            'name' => 'Client 2',
            'email' => 'client2@immo.com',
            'password' => Hash::make('password'),
            'role' => 'client',
            'active' => true,
        ]);

        // ======================
        // BIENS
        // ======================
        $bien1 = Bien::create([
            'titre' => 'Maison Moderne',
            'description' => 'Maison avec 4 chambres',
            'prix' => 150000,
            'type' => 'maison',
            'statut' => 'disponible',
            'user_id' => $agent1->id,
        ]);

        $bien2 = Bien::create([
            'titre' => 'Appartement Centre Ville',
            'description' => 'Appartement 3 pièces',
            'prix' => 90000,
            'type' => 'appartement',
            'statut' => 'disponible',
            'user_id' => $agent2->id,
        ]);

        // ======================
        // DEMANDES
        // ======================
        Demande::create([
            'client_id' => $client1->id,
            'bien_id' => $bien1->id,
            'message' => 'Je suis intéressé par ce bien.',
            'statut' => 'en_attente',
        ]);

        // ======================
        // TRANSACTIONS
        // ======================
        Transaction::create([
            'bien_id' => $bien2->id,
            'client_id' => $client2->id,
            'agent_id' => $agent2->id,
            'type' => 'vente',
            'montant' => 90000,
            'date_transaction' => now(),
        ]);
    }
}