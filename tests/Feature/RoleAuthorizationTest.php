<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_routes_require_authentication(): void
    {
        $this->getJson('/api/dashboard')->assertUnauthorized();
    }

    public function test_buyer_cannot_create_a_product(): void
    {
        $user = User::factory()->create(['role' => 'buyer']);

        $this->actingAs($user)->postJson('/api/products', [])->assertForbidden();
    }
}
