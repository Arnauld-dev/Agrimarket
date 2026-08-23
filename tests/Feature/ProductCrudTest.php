<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ProducerProfile;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_producer_can_create_read_update_and_delete_own_product(): void
    {
        $user = $this->producer();
        $category = Category::create(['name' => 'Céréales', 'slug' => 'cereales']);
        $data = $this->productData($category);

        $create = $this->actingAs($user)->postJson('/api/producer/products', $data);
        $create->assertCreated()->assertJsonPath('message', 'Produit créé avec succès.');
        $product = Product::firstOrFail();
        $this->assertSame($user->producerProfile->id, $product->producer_id);

        $this->actingAs($user)->getJson('/api/producer/products/' . $product->id)->assertOk()->assertJsonPath('id', $product->id);
        $this->actingAs($user)->patchJson('/api/producer/products/' . $product->id, ['name' => 'Maïs amélioré'])->assertOk()->assertJsonPath('data.name', 'Maïs amélioré');
        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Maïs amélioré']);

        $this->actingAs($user)->deleteJson('/api/producer/products/' . $product->id)->assertOk()->assertJsonPath('message', 'Produit supprimé avec succès.');
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_product_creation_validates_required_fields(): void
    {
        $this->actingAs($this->producer())->postJson('/api/producer/products', [])->assertUnprocessable()->assertJsonValidationErrors(['category_id', 'name', 'quantity_available', 'price_per_unit', 'province', 'commune']);
    }

    public function test_producer_cannot_read_update_or_delete_another_producers_product(): void
    {
        $owner = $this->producer();
        $other = $this->producer();
        $category = Category::create(['name' => 'Légumes', 'slug' => 'legumes']);
        $product = Product::create($this->productData($category) + ['producer_id' => $owner->producerProfile->id, 'slug' => 'produit-test']);

        $this->actingAs($other)->getJson('/api/producer/products/' . $product->id)->assertForbidden();
        $this->actingAs($other)->patchJson('/api/producer/products/' . $product->id, ['name' => 'Tentative'])->assertForbidden();
        $this->actingAs($other)->deleteJson('/api/producer/products/' . $product->id)->assertForbidden();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => $product->name]);
    }

    private function producer(): User
    {
        $user = User::factory()->create(['role' => 'producer']);
        ProducerProfile::create(['user_id' => $user->id, 'producer_type' => 'individual']);
        return $user->load('producerProfile');
    }

    private function productData(Category $category): array
    {
        return [
            'category_id' => $category->id,
            'name' => 'Maïs blanc',
            'description' => 'Récolte locale.',
            'quantity_available' => 500,
            'unit' => 'kg',
            'price_per_unit' => 1200,
            'minimum_order_quantity' => 10,
            'quality_grade' => 'Premium',
            'harvest_date' => '2026-08-01',
            'province' => 'Ngozi',
            'commune' => 'Ngozi',
            'status' => 'disponible',
        ];
    }
}
