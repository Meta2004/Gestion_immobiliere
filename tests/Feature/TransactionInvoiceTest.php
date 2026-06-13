<?php

namespace Tests\Feature;

use App\Models\Bien;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionInvoiceTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $agent;
    protected $client;
    protected $otherClient;
    protected $transaction;

    protected function setUp(): void
    {
        parent::setUp();

        // Create users
        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'active' => true,
        ]);

        $this->agent = User::create([
            'name' => 'Agent User',
            'email' => 'agent@test.com',
            'password' => bcrypt('password'),
            'role' => 'agent',
            'active' => true,
        ]);

        $this->client = User::create([
            'name' => 'Client User',
            'email' => 'client@test.com',
            'password' => bcrypt('password'),
            'role' => 'client',
            'active' => true,
        ]);

        $this->otherClient = User::create([
            'name' => 'Other Client',
            'email' => 'otherclient@test.com',
            'password' => bcrypt('password'),
            'role' => 'client',
            'active' => true,
        ]);

        // Create bien and transaction
        $bien = Bien::create([
            'titre' => 'Maison Test',
            'description' => 'Description Maison',
            'prix' => 100000,
            'type' => 'maison',
            'statut' => 'disponible',
            'user_id' => $this->agent->id,
        ]);

        $this->transaction = Transaction::create([
            'bien_id' => $bien->id,
            'client_id' => $this->client->id,
            'agent_id' => $this->agent->id,
            'type' => 'vente',
            'montant' => 100000,
            'commission_agence' => 5000,
            'date_transaction' => now(),
        ]);
    }

    public function test_admin_can_access_any_invoice()
    {
        $response = $this->actingAs($this->admin)
            ->get(route('transactions.facture', $this->transaction));

        $response->assertStatus(200);
        $response->assertSee('Facture');
        $response->assertSee('FAC-');
    }

    public function test_managing_agent_can_access_invoice()
    {
        $response = $this->actingAs($this->agent)
            ->get(route('transactions.facture', $this->transaction));

        $response->assertStatus(200);
        $response->assertSee('Facture');
    }

    public function test_buying_client_can_access_invoice()
    {
        $response = $this->actingAs($this->client)
            ->get(route('transactions.facture', $this->transaction));

        $response->assertStatus(200);
        $response->assertSee('Facture');
    }

    public function test_unauthorized_user_cannot_access_invoice()
    {
        $response = $this->actingAs($this->otherClient)
            ->get(route('transactions.facture', $this->transaction));

        $response->assertStatus(403);
    }

    public function test_guest_is_redirected_to_login()
    {
        $response = $this->get(route('transactions.facture', $this->transaction));

        $response->assertRedirect('/login');
    }
}
