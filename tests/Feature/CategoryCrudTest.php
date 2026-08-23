<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ProducerProfile;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_read_update_and_delete_category_via_api(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // 1. Create
        $response = $this->actingAs($admin)->postJson('/api/admin/categories', [
            'name' => 'Céréales & Grains',
            'description' => 'Maïs, blé, riz, sorgho.',
            'status' => 'active',
        ]);
        $response->assertCreated()->assertJsonPath('message', 'Catégorie créée avec succès.');
        $category = Category::where('name', 'Céréales & Grains')->firstOrFail();

        // 2. Read index & show
        $this->actingAs($admin)->getJson('/api/admin/categories')->assertOk();
        $this->actingAs($admin)->getJson('/api/admin/categories/' . $category->id)->assertOk()->assertJsonPath('id', $category->id);

        // 3. Update
        $this->actingAs($admin)->putJson('/api/admin/categories/' . $category->id, [
            'name' => 'Céréales Modernes',
            'description' => 'Description modifiée',
            'status' => 'active',
        ])->assertOk()->assertJsonPath('message', 'Catégorie modifiée avec succès.');
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Céréales Modernes']);

        // 4. Delete
        $this->actingAs($admin)->deleteJson('/api/admin/categories/' . $category->id)
            ->assertOk()
            ->assertJsonPath('message', 'Catégorie supprimée avec succès.');
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_category_validation_requires_name(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->postJson('/api/admin/categories', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name']);
    }

    public function test_non_admin_cannot_access_or_modify_admin_categories(): void
    {
        $producer = User::factory()->create(['role' => 'producer']);
        $buyer = User::factory()->create(['role' => 'buyer']);
        $category = Category::create(['name' => 'Fruits', 'slug' => 'fruits']);

        // Producer blocked
        $this->actingAs($producer)->getJson('/api/admin/categories')->assertForbidden();
        $this->actingAs($producer)->postJson('/api/admin/categories', ['name' => 'Interdit'])->assertForbidden();
        $this->actingAs($producer)->deleteJson('/api/admin/categories/' . $category->id)->assertForbidden();

        // Buyer blocked
        $this->actingAs($buyer)->get(route('admin.categories.index'))->assertForbidden();
    }

    public function test_admin_can_manage_categories_via_web_interfaces(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // 1. Liste
        $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk();

        // 2. Formulaire création
        $this->actingAs($admin)->get(route('admin.categories.create'))->assertOk();

        // 3. Soumission création
        $response = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Légumineuses',
            'description' => 'Haricots, pois, soja.',
            'status' => 'active',
        ]);
        $response->assertRedirect(route('admin.categories.index'))->assertSessionHas('success');
        $category = Category::where('name', 'Légumineuses')->firstOrFail();

        // 4. Consultation show
        $this->actingAs($admin)->get(route('admin.categories.show', $category))->assertOk()->assertSee('Légumineuses');

        // 5. Formulaire édition
        $this->actingAs($admin)->get(route('admin.categories.edit', $category))->assertOk();

        // 6. Soumission édition
        $updateResponse = $this->actingAs($admin)->put(route('admin.categories.update', $category), [
            'name' => 'Légumineuses Bio',
            'description' => 'Nouvelle description',
            'status' => 'active',
        ]);
        $updateResponse->assertRedirect(route('admin.categories.show', $category))->assertSessionHas('success');
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Légumineuses Bio']);

        // 7. Suppression
        $deleteResponse = $this->actingAs($admin)->delete(route('admin.categories.destroy', $category));
        $deleteResponse->assertRedirect(route('admin.categories.index'))->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_cannot_delete_category_with_existing_products(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $producerUser = User::factory()->create(['role' => 'producer']);
        $producer = ProducerProfile::create(['user_id' => $producerUser->id, 'producer_type' => 'individual']);
        $category = Category::create(['name' => 'Tubers', 'slug' => 'tubers']);

        Product::create([
            'producer_id' => $producer->id,
            'category_id' => $category->id,
            'name' => 'Manioc',
            'slug' => 'manioc-123',
            'quantity_available' => 100,
            'unit' => 'kg',
            'price_per_unit' => 500,
            'currency' => 'Fbu',
            'minimum_order_quantity' => 1,
            'province' => 'Gitega',
            'commune' => 'Gitega',
            'status' => 'disponible',
        ]);

        $this->actingAs($admin)->deleteJson('/api/admin/categories/' . $category->id)->assertStatus(422);
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }
}
