<?php

namespace Tests\Feature\Api;

use App\Models\Bien;
use App\Models\BienPhoto;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Visite;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GestionImmobiliereApiTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected $agent;

    protected $client;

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
            'budget' => 250000.00,
            'preferences' => 'Villa avec piscine',
            'referent_agent_id' => $this->agent->id,
        ]);
    }

    public function test_get_biens_with_advanced_filters()
    {
        // Create properties
        Bien::create([
            'titre' => 'Appartement Chic',
            'description' => 'Un bel appartement',
            'prix' => 120000,
            'surface' => 60,
            'type' => 'Appartement',
            'transaction_type' => 'vente',
            'statut' => 'Disponible',
            'quartier' => 'Downtown',
            'user_id' => $this->agent->id,
        ]);

        Bien::create([
            'titre' => 'Villa Royale',
            'description' => 'Grande villa',
            'prix' => 450000,
            'surface' => 200,
            'type' => 'Villa',
            'transaction_type' => 'location',
            'statut' => 'Disponible',
            'quartier' => 'Suburbia',
            'user_id' => $this->agent->id,
        ]);

        // Request without filters
        $response = $this->actingAs($this->agent)->getJson('/api/v1/biens');
        $response->assertOk();
        $this->assertCount(2, $response->json('data'));

        // Request with filters
        $response = $this->actingAs($this->agent)->getJson('/api/v1/biens?type=Villa&transaction=location');
        $response->assertOk();
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals('Villa Royale', $response->json('data.0.titre'));

        // Request with price range
        $response = $this->actingAs($this->agent)->getJson('/api/v1/biens?price_min=200000&price_max=500000');
        $response->assertOk();
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals('Villa Royale', $response->json('data.0.titre'));

        // Request with surface min
        $response = $this->actingAs($this->agent)->getJson('/api/v1/biens?surface_min=50');
        $response->assertOk();
        $this->assertCount(2, $response->json('data'));
    }

    public function test_store_bien_with_multiple_photos()
    {
        Storage::fake('public');

        $photo1 = UploadedFile::fake()->create('photo1.jpg', 100, 'image/jpeg');
        $photo2 = UploadedFile::fake()->create('photo2.jpg', 100, 'image/jpeg');

        $response = $this->actingAs($this->agent)->postJson('/api/v1/biens', [
            'titre' => 'Bureau Lumineux',
            'description' => 'Un grand espace de bureau',
            'prix' => 1500,
            'surface' => 80,
            'type' => 'Bureau',
            'transaction' => 'Location', // normalized to location
            'statut' => 'Disponible',
            'adresse' => '12 Route du Tech',
            'quartier' => 'Zone Industrielle',
            'gps_lat' => 42.123456,
            'gps_lng' => 2.987654,
            'photos' => [$photo1, $photo2],
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('biens', [
            'titre' => 'Bureau Lumineux',
            'transaction_type' => 'location',
            'gps_lat' => 42.123456,
        ]);

        $this->assertCount(2, $response->json('photos'));

        // Ensure files are saved
        $path1 = $response->json('photos.0.path');
        $path2 = $response->json('photos.1.path');
        Storage::disk('public')->assertExists($path1);
        Storage::disk('public')->assertExists($path2);
    }

    public function test_get_bien_detail_with_photos_and_agent()
    {
        $bien = Bien::create([
            'titre' => 'Terrain Vague',
            'description' => 'Un grand terrain constructible',
            'prix' => 80000,
            'surface' => 500,
            'type' => 'Terrain',
            'transaction_type' => 'vente',
            'statut' => 'Disponible',
            'user_id' => $this->agent->id,
        ]);

        BienPhoto::create([
            'bien_id' => $bien->id,
            'path' => 'bien_photos/photo.jpg',
        ]);

        $response = $this->actingAs($this->agent)->getJson("/api/v1/biens/{$bien->id}");
        $response->assertOk();
        $response->assertJsonStructure([
            'id', 'titre', 'photos', 'agent',
        ]);
        $this->assertEquals('Terrain Vague', $response->json('titre'));
        $this->assertEquals('agent@test.com', $response->json('agent.email'));
        $this->assertCount(1, $response->json('photos'));
    }

    public function test_store_photos_multiple_upload()
    {
        Storage::fake('public');

        $bien = Bien::create([
            'titre' => 'Commerce Central',
            'description' => 'Local commercial',
            'prix' => 1200,
            'surface' => 45,
            'type' => 'Commerce',
            'transaction_type' => 'location',
            'statut' => 'Disponible',
            'user_id' => $this->agent->id,
        ]);

        $photo = UploadedFile::fake()->create('image.png', 100, 'image/png');

        $response = $this->actingAs($this->agent)->postJson("/api/v1/biens/{$bien->id}/photos", [
            'photos' => [$photo],
        ]);

        $response->assertStatus(201);
        $this->assertCount(1, $response->json('photos'));
        $path = $response->json('photos.0.path');
        Storage::disk('public')->assertExists($path);
    }

    public function test_get_clients_returns_history_and_details()
    {
        // Create a property
        $bien = Bien::create([
            'titre' => 'Appartement Test',
            'description' => 'Appartement',
            'prix' => 100000,
            'surface' => 50,
            'type' => 'Appartement',
            'transaction_type' => 'vente',
            'statut' => 'Disponible',
            'user_id' => $this->agent->id,
        ]);

        // Create a visit for this client
        Visite::create([
            'client_id' => $this->client->id,
            'bien_id' => $bien->id,
            'agent_id' => $this->agent->id,
            'date_visite' => now(),
            'statut' => 'Planifiée',
            'remarques' => 'Visite intéressante',
        ]);

        // Create a transaction for this client
        Transaction::create([
            'bien_id' => $bien->id,
            'client_id' => $this->client->id,
            'agent_id' => $this->agent->id,
            'type' => 'vente',
            'montant' => 100000,
            'commission_agence' => 5000,
            'date_transaction' => now(),
        ]);

        $response = $this->actingAs($this->agent)->getJson('/api/v1/clients');
        $response->assertOk();

        // Should return our client with referent agent and history
        $response->assertJsonFragment([
            'role' => 'client',
            'budget' => 250000,
            'preferences' => 'Villa avec piscine',
        ]);

        $this->assertNotEmpty($response->json('data.0.visites_as_client'));
        $this->assertNotEmpty($response->json('data.0.transactions_as_client'));
        $this->assertEquals('Appartement Test', $response->json('data.0.visites_as_client.0.bien.titre'));
        $this->assertEquals('Appartement Test', $response->json('data.0.transactions_as_client.0.bien.titre'));
    }

    public function test_store_visite_scheduling()
    {
        $bien = Bien::create([
            'titre' => 'Villa Test',
            'description' => 'Description',
            'prix' => 300000,
            'type' => 'Villa',
            'transaction_type' => 'vente',
            'statut' => 'Disponible',
            'user_id' => $this->agent->id,
        ]);

        $response = $this->actingAs($this->agent)->postJson('/api/v1/visites', [
            'client_id' => $this->client->id,
            'bien_id' => $bien->id,
            'agent_id' => $this->agent->id,
            'date_visite' => '2026-06-12 14:00:00',
            'statut' => 'Planifiée',
            'rapport' => 'Première prise de contact',
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('visites', [
            'client_id' => $this->client->id,
            'bien_id' => $bien->id,
            'statut' => 'Planifiée',
            'remarques' => 'Première prise de contact',
        ]);

        // Ensure rapport appends works
        $this->assertEquals('Première prise de contact', $response->json('rapport'));
    }

    public function test_update_visite_status_and_rapport()
    {
        $bien = Bien::create([
            'titre' => 'Villa Test',
            'description' => 'Description',
            'prix' => 300000,
            'type' => 'Villa',
            'transaction_type' => 'vente',
            'statut' => 'Disponible',
            'user_id' => $this->agent->id,
        ]);

        $visite = Visite::create([
            'client_id' => $this->client->id,
            'bien_id' => $bien->id,
            'agent_id' => $this->agent->id,
            'date_visite' => now(),
            'statut' => 'Planifiée',
            'remarques' => 'Initiale',
        ]);

        $response = $this->actingAs($this->agent)->putJson("/api/v1/visites/{$visite->id}", [
            'statut' => 'Réalisée',
            'rapport' => 'Client très intéressé, fera une offre bientôt.',
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('visites', [
            'id' => $visite->id,
            'statut' => 'Réalisée',
            'remarques' => 'Client très intéressé, fera une offre bientôt.',
        ]);
        $this->assertEquals('Client très intéressé, fera une offre bientôt.', $response->json('rapport'));
    }

    public function test_store_transaction()
    {
        Storage::fake('public');

        $bien = Bien::create([
            'titre' => 'Villa Test',
            'description' => 'Description',
            'prix' => 300000,
            'type' => 'Villa',
            'transaction_type' => 'vente',
            'statut' => 'Disponible',
            'user_id' => $this->agent->id,
        ]);

        $document = UploadedFile::fake()->create('contrat.pdf', 500, 'application/pdf');

        $response = $this->actingAs($this->agent)->postJson('/api/v1/transactions', [
            'bien_id' => $bien->id,
            'client_id' => $this->client->id,
            'agent_id' => $this->agent->id,
            'type' => 'Vente', // will be normalized to vente
            'montant' => 295000,
            'commission_agence' => 14750,
            'documents' => [$document],
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('transactions', [
            'bien_id' => $bien->id,
            'client_id' => $this->client->id,
            'type' => 'vente',
            'montant' => 295000,
            'commission_agence' => 14750,
        ]);

        // Ensure bien status is updated to Vendu-Loué
        $bien->refresh();
        $this->assertEquals('Vendu-Loué', $bien->statut);

        $this->assertCount(1, $response->json('documents'));
        $docPath = $response->json('documents.0.path');
        Storage::disk('public')->assertExists($docPath);
    }

    public function test_get_dashboard()
    {
        // Create 2 available, 1 sold
        Bien::create([
            'titre' => 'Bien 1',
            'description' => 'Desc',
            'prix' => 100000,
            'type' => 'Appartement',
            'transaction_type' => 'vente',
            'statut' => 'Disponible',
            'user_id' => $this->agent->id,
        ]);

        Bien::create([
            'titre' => 'Bien 2',
            'description' => 'Desc',
            'prix' => 200000,
            'type' => 'Villa',
            'transaction_type' => 'vente',
            'statut' => 'Disponible',
            'user_id' => $this->agent->id,
        ]);

        $bienSold = Bien::create([
            'titre' => 'Bien 3',
            'description' => 'Desc',
            'prix' => 300000,
            'type' => 'Villa',
            'transaction_type' => 'vente',
            'statut' => 'Vendu-Loué',
            'user_id' => $this->agent->id,
        ]);

        // Create transaction
        Transaction::create([
            'bien_id' => $bienSold->id,
            'client_id' => $this->client->id,
            'agent_id' => $this->agent->id,
            'type' => 'vente',
            'montant' => 300000,
            'commission_agence' => 15000,
            'date_transaction' => now(),
        ]);

        $response = $this->actingAs($this->agent)->getJson('/api/v1/dashboard');
        $response->assertOk();

        $response->assertJsonFragment([
            'disponibles' => 2,
            'vendus_loues' => 1,
            'archives' => 0,
        ]);

        $this->assertEquals(15000, $response->json('revenus_commissions'));
        $this->assertNotEmpty($response->json('performance_par_agent'));
        $this->assertEquals($this->agent->id, $response->json('performance_par_agent.0.agent_id'));
        $this->assertEquals(15000, $response->json('performance_par_agent.0.commission'));
    }
}
