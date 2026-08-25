<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ProducerProfile;
use App\Models\BuyerProfile;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_demo_workflow_scenario(): void
    {
        // 1. Inscription et Profil
        // Producteur à Gitega
        $producerUser = User::factory()->create([
            'name' => 'Jean Gitega',
            'email' => 'jean@gitega.bi',
            'role' => 'producer',
            'province' => 'Gitega',
            'commune' => 'Gitega',
        ]);
        $producerProfile = ProducerProfile::create([
            'user_id' => $producerUser->id,
            'producer_type' => 'individual',
        ]);

        // Acheteur à Bujumbura
        $buyerUser = User::factory()->create([
            'name' => 'Aline Bujumbura',
            'email' => 'aline@bujumbura.bi',
            'role' => 'buyer',
            'province' => 'Bujumbura Mairie',
            'commune' => 'Rohero',
        ]);
        $buyerProfile = BuyerProfile::create([
            'user_id' => $buyerUser->id,
            'buyer_type' => 'individual',
        ]);

        $category = Category::create([
            'name' => 'Céréales',
            'slug' => 'cereales',
            'status' => 'active',
        ]);

        // 2. Publier un produit (Maïs - 2000 kg - 1200 FBu/kg)
        $productData = [
            'category_id' => $category->id,
            'name' => 'Maïs',
            'description' => 'Maïs local de Gitega',
            'quantity_available' => 2000,
            'unit' => 'kg',
            'price_per_unit' => 1200,
            'minimum_order_quantity' => 10,
            'quality_grade' => 'Premium',
            'harvest_date' => '2026-08-10',
            'province' => 'Gitega',
            'commune' => 'Gitega',
            'status' => 'disponible',
        ];

        // Créer le produit via l'interface web (store)
        $this->actingAs($producerUser)
            ->post(route('producer.products.store'), $productData)
            ->assertRedirect(route('producer.products.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('products', [
            'name' => 'Maïs',
            'quantity_available' => 2000,
            'price_per_unit' => 1200,
            'province' => 'Gitega',
        ]);

        $product = Product::firstOrFail();

        // 3. Produit visible sur Marketplace & Recherche
        $this->actingAs($buyerUser)
            ->get(route('marketplace', ['search' => 'Maïs']))
            ->assertOk()
            ->assertSee('Maïs')
            ->assertSee('Gitega')
            ->assertSee('1 200');

        // 4. Commande de 500 kg
        // Ajouter au panier
        $responseCartStore = $this->actingAs($buyerUser)
            ->from(route('marketplace'))
            ->post(route('cart.store', $product), ['quantity' => 500]);
        
        $responseCartStore->assertSessionHasNoErrors();
        $responseCartStore->assertRedirect(route('marketplace'));

        // Vérifier panier
        $responseCartIndex = $this->actingAs($buyerUser)
            ->get(route('cart.index'));
        $responseCartIndex->assertSessionHasNoErrors();
        $responseCartIndex->assertOk()
            ->assertSee('500')
            ->assertSee('600 000'); // 500 * 1200

        // Passer à la caisse
        $this->actingAs($buyerUser)
            ->get(route('checkout'))
            ->assertOk();

        // Confirmer la commande
        $checkoutData = [
            'delivery_address' => 'Boulevard de l\'Uprona',
            'delivery_province' => 'Bujumbura Mairie',
            'delivery_commune' => 'Rohero',
            'payment_method' => 'mobile_money',
            'notes' => 'Livraison rapide svp',
        ];

        $response = $this->actingAs($buyerUser)
            ->from(route('checkout'))
            ->post(route('checkout.confirm'), $checkoutData);

        $response->assertSessionHasNoErrors();

        // Devrait rediriger vers orders.show pour la nouvelle commande
        $order = Order::firstOrFail();
        $response->assertRedirect(route('orders.show', $order));

        // Vérifier que la commande #AM0001 a été générée
        $this->assertEquals('AM0001', $order->order_number);
        $this->assertEquals(600000, $order->subtotal);
        $this->assertEquals(10000, $order->delivery_fee);
        $this->assertEquals(610000, $order->total_amount); // 600k subtotal + 10k delivery
        $this->assertEquals('pending', $order->status);

        // Vérifier que la quantité disponible de maïs a diminué (2000 - 500 = 1500)
        $product->refresh();
        $this->assertEquals(1500, $product->quantity_available);

        // 5. Réception de la commande et Acceptation par le producteur
        // Producteur accède à la commande
        $this->actingAs($producerUser)
            ->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('AM0001')
            ->assertSee('En attente');

        // Producteur accepte la commande (confirmed)
        $this->actingAs($producerUser)
            ->patch(route('orders.updateStatus', $order), ['status' => 'confirmed'])
            ->assertRedirect(route('orders.show', $order))
            ->assertSessionHas('status');

        $order->refresh();
        $this->assertEquals('confirmed', $order->status);
        $this->assertNotNull($order->confirmed_at);

        // 6. Livraison (shipped -> delivered)
        // Transition vers shipped
        $this->actingAs($producerUser)
            ->patch(route('orders.updateStatus', $order), ['status' => 'shipped'])
            ->assertRedirect(route('orders.show', $order));

        $order->refresh();
        $this->assertEquals('shipped', $order->status);

        // Transition vers delivered (Terminée)
        $this->actingAs($producerUser)
            ->patch(route('orders.updateStatus', $order), ['status' => 'delivered'])
            ->assertRedirect(route('orders.show', $order));

        $order->refresh();
        $this->assertEquals('delivered', $order->status);
        $this->assertNotNull($order->delivered_at);
    }
}
