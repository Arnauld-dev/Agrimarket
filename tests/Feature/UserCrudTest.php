<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_read_update_and_delete_users_via_api(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // 1. Create Producer
        $createResponse = $this->actingAs($admin)->postJson('/api/admin/users', [
            'name' => 'Jean Baptiste',
            'email' => 'jean@agrimarket.bi',
            'phone' => '+257 79 123 456',
            'password' => 'secret1234',
            'role' => 'producer',
            'status' => 'active',
            'province' => 'Ngozi',
            'commune' => 'Mwumba',
        ]);
        $createResponse->assertCreated()->assertJsonPath('message', 'Utilisateur créé avec succès.');
        $this->assertArrayNotHasKey('password', $createResponse->json('data'));

        $user = User::where('email', 'jean@agrimarket.bi')->firstOrFail();
        $this->assertTrue(Hash::check('secret1234', $user->password));
        $this->assertNotNull($user->producerProfile);

        // 2. Read with filters
        $this->actingAs($admin)->getJson('/api/admin/users?role=producer&status=active')->assertOk();
        $this->actingAs($admin)->getJson('/api/admin/users/' . $user->id)->assertOk()->assertJsonPath('email', 'jean@agrimarket.bi');

        // 3. Update without changing password
        $updateResponse = $this->actingAs($admin)->putJson('/api/admin/users/' . $user->id, [
            'name' => 'Jean Baptiste Modifié',
            'phone' => '+257 79 999 888',
            'role' => 'producer',
            'status' => 'inactive',
        ]);
        $updateResponse->assertOk()->assertJsonPath('message', 'Utilisateur modifié avec succès.');
        $user->refresh();
        $this->assertSame('Jean Baptiste Modifié', $user->name);
        $this->assertSame('inactive', $user->status);
        $this->assertTrue(Hash::check('secret1234', $user->password)); // Password preserved

        // 4. Delete
        $deleteResponse = $this->actingAs($admin)->deleteJson('/api/admin/users/' . $user->id);
        $deleteResponse->assertOk()->assertJsonPath('message', 'Utilisateur supprimé avec succès.');
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_user_creation_validates_email_uniqueness_and_required_fields(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $existing = User::factory()->create(['email' => 'duplicate@agrimarket.bi']);

        // Missing required
        $this->actingAs($admin)->postJson('/api/admin/users', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'password', 'role', 'status']);

        // Duplicate email
        $this->actingAs($admin)->postJson('/api/admin/users', [
            'name' => 'Test User',
            'email' => 'duplicate@agrimarket.bi',
            'password' => 'password123',
            'role' => 'buyer',
            'status' => 'active',
        ])->assertUnprocessable()->assertJsonValidationErrors(['email']);
    }

    public function test_admin_cannot_delete_themselves(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->deleteJson('/api/admin/users/' . $admin->id)
            ->assertStatus(422)
            ->assertJsonPath('message', 'Vous ne pouvez pas supprimer votre propre compte.');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_non_admin_cannot_access_or_manage_users(): void
    {
        $producer = User::factory()->create(['role' => 'producer']);
        $buyer = User::factory()->create(['role' => 'buyer']);

        $this->actingAs($producer)->getJson('/api/admin/users')->assertForbidden();
        $this->actingAs($producer)->postJson('/api/admin/users', ['name' => 'Hack'])->assertForbidden();

        $this->actingAs($buyer)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($buyer)->get(route('admin.users.create'))->assertForbidden();
    }

    public function test_admin_can_manage_users_via_web_interfaces(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // 1. Index
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();

        // 2. Create form
        $this->actingAs($admin)->get(route('admin.users.create'))->assertOk();

        // 3. Store
        $postResponse = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Transporteur Express',
            'email' => 'trans@agrimarket.bi',
            'phone' => '+257 71 000 111',
            'password' => 'secret1234',
            'role' => 'transporter',
            'status' => 'active',
            'province' => 'Bujumbura Mairie',
            'commune' => 'Mukaza',
        ]);
        $postResponse->assertRedirect(route('admin.users.index'))->assertSessionHas('success');
        $user = User::where('email', 'trans@agrimarket.bi')->firstOrFail();
        $this->assertNotNull($user->transporterProfile);

        // 4. Show
        $this->actingAs($admin)->get(route('admin.users.show', $user))->assertOk()->assertSee($user->name);

        // 5. Edit form
        $this->actingAs($admin)->get(route('admin.users.edit', $user))->assertOk();

        // 6. Update
        $putResponse = $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => 'Transporteur Pro',
            'email' => 'trans@agrimarket.bi',
            'role' => 'transporter',
            'status' => 'active',
        ]);
        $putResponse->assertRedirect(route('admin.users.show', $user))->assertSessionHas('success');
        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Transporteur Pro']);

        // 7. Delete
        $deleteResponse = $this->actingAs($admin)->delete(route('admin.users.destroy', $user));
        $deleteResponse->assertRedirect(route('admin.users.index'))->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }
}
