<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // ensure roles exist if factories rely on them
    }

    public function test_admin_can_view_user_index()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->count(3)->create();

        $response = $this->actingAs($admin)->get(route('admin.users.index'));
        $response->assertOk();
        $response->assertSee('Gestion des utilisateurs');
    }

    public function test_non_admin_cannot_access_admin_routes()
    {
        $user = User::factory()->create(['role' => 'client']);
        $response = $this->actingAs($user)->get(route('admin.users.index'));
        $response->assertStatus(403);
    }

    public function test_disabled_user_cannot_log_in()
    {
        $user = User::factory()->create(['active' => false]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        // should not be authenticated and should redirect back
        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_admin_redirects_to_admin_dashboard_after_login()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_client_redirects_to_user_dashboard_after_login()
    {
        $client = User::factory()->create(['role' => 'client']);

        $response = $this->post('/login', [
            'email' => $client->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($client);
        $response->assertRedirect(route('dashboard'));
    }

    public function test_admin_can_create_update_and_delete_user()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // create
        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'New User',
            'email' => 'new@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'agent',
            'active' => 1,
        ]);
        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['email' => 'new@example.com']);

        $user = User::where('email','new@example.com')->first();

        // update
        $response = $this->actingAs($admin)->patch(route('admin.users.update',$user), [
            'name' => 'Updated User',
            'email' => 'updated@example.com',
            'role' => 'client',
            'active' => 0,
        ]);
        $response->assertRedirect(route('admin.users.index'));
        $user->refresh();
        $this->assertSame('Updated User', $user->name);
        // active is stored as 0/1; cast to bool for assertion
        $this->assertFalse((bool) $user->active);

        // delete
        $response = $this->actingAs($admin)->delete(route('admin.users.destroy',$user));
        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['email' => 'updated@example.com']);
    }

    public function test_admin_can_view_dashboard()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertOk();
        $response->assertSee('Volume des ventes');
        $response->assertSee('Commissions agence cumulées');
        $response->assertSee('Performance des agents');
    }
}

