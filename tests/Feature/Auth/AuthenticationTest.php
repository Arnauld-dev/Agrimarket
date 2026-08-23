<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_admin_can_authenticate_and_access_admin_routes(): void
    {
        $this->artisan('app:create-users');

        $response = $this->post('/login', [
            'email' => 'admin@agrimarket.bi',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));

        $admin = User::where('email', 'admin@agrimarket.bi')->first();
        $this->assertSame('admin', $admin->role);

        // Can access admin categories & users
        $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
    }

    public function test_producer_can_authenticate_and_access_producer_routes(): void
    {
        $this->artisan('app:create-users');

        $response = $this->post('/login', [
            'email' => 'producteur@agrimarket.bi',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));

        $producer = User::where('email', 'producteur@agrimarket.bi')->first();
        $this->assertSame('producer', $producer->role);

        $this->actingAs($producer)->get(route('producer.products.index'))->assertOk();
        $this->actingAs($producer)->get(route('producer.farms.index'))->assertOk();
    }

    public function test_transporter_can_authenticate_and_access_transporter_routes(): void
    {
        $this->artisan('app:create-users');

        $response = $this->post('/login', [
            'email' => 'transporteur@agrimarket.bi',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));

        $transporter = User::where('email', 'transporteur@agrimarket.bi')->first();
        $this->assertSame('transporter', $transporter->role);

        $this->actingAs($transporter)->get(route('transporter.vehicles.index'))->assertOk();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
