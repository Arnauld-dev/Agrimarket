<?php

namespace Tests\Feature;

use App\Models\Farm;
use App\Models\ProducerProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FarmCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_producer_can_create_read_update_and_delete_farm_via_api(): void
    {
        $producerUser = User::factory()->create(['role' => 'producer', 'status' => 'active']);
        $producerProfile = ProducerProfile::create([
            'user_id' => $producerUser->id,
            'producer_type' => 'individual',
        ]);

        // 1. Create (Store)
        $farmPayload = [
            'name' => 'Ferme de Ngozi',
            'area_hectares' => 3.50,
            'province' => 'Ngozi',
            'commune' => 'Mwumba',
            'zone' => 'Zone Centre',
            'colline' => 'Colline Muremera',
            'latitude' => -2.9075,
            'longitude' => 29.8306,
        ];

        $postResponse = $this->actingAs($producerUser)
            ->postJson('/api/producer/farms', $farmPayload);

        $postResponse->assertStatus(201)
            ->assertJsonPath('data.name', 'Ferme de Ngozi')
            ->assertJsonPath('data.producer_id', $producerProfile->id);

        $farmId = $postResponse->json('data.id');
        $this->assertDatabaseHas('farms', [
            'id' => $farmId,
            'name' => 'Ferme de Ngozi',
            'producer_id' => $producerProfile->id,
        ]);

        // 2. Read (Index)
        $this->actingAs($producerUser)
            ->getJson('/api/producer/farms')
            ->assertOk()
            ->assertJsonPath('data.0.id', $farmId);

        // 3. Read (Show)
        $this->actingAs($producerUser)
            ->getJson("/api/producer/farms/{$farmId}")
            ->assertOk()
            ->assertJsonPath('name', 'Ferme de Ngozi');

        // 4. Update
        $putResponse = $this->actingAs($producerUser)
            ->putJson("/api/producer/farms/{$farmId}", [
                'name' => 'Ferme Biologique de Ngozi',
                'area_hectares' => 4.25,
                'province' => 'Ngozi',
            ]);

        $putResponse->assertOk()
            ->assertJsonPath('data.name', 'Ferme Biologique de Ngozi');

        $this->assertDatabaseHas('farms', [
            'id' => $farmId,
            'name' => 'Ferme Biologique de Ngozi',
            'area_hectares' => 4.25,
        ]);

        // 5. Delete
        $this->actingAs($producerUser)
            ->deleteJson("/api/producer/farms/{$farmId}")
            ->assertOk()
            ->assertJson(['message' => 'Exploitation supprimee avec succes.']);

        $this->assertDatabaseMissing('farms', ['id' => $farmId]);
    }

    public function test_farm_creation_validation_requires_name(): void
    {
        $producerUser = User::factory()->create(['role' => 'producer', 'status' => 'active']);

        $this->actingAs($producerUser)
            ->postJson('/api/producer/farms', [
                'province' => 'Ngozi',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    }

    public function test_producer_cannot_modify_or_delete_another_producers_farm(): void
    {
        $producer1 = User::factory()->create(['role' => 'producer', 'status' => 'active']);
        $profile1 = ProducerProfile::create(['user_id' => $producer1->id, 'producer_type' => 'individual']);

        $producer2 = User::factory()->create(['role' => 'producer', 'status' => 'active']);
        $profile2 = ProducerProfile::create(['user_id' => $producer2->id, 'producer_type' => 'individual']);

        $farm1 = Farm::create([
            'producer_id' => $profile1->id,
            'name' => 'Exploitation Producteur 1',
            'province' => 'Gitega',
        ]);

        // Producer 2 tries to view farm 1
        $this->actingAs($producer2)
            ->getJson("/api/producer/farms/{$farm1->id}")
            ->assertForbidden();

        // Producer 2 tries to update farm 1
        $this->actingAs($producer2)
            ->putJson("/api/producer/farms/{$farm1->id}", ['name' => 'Tentative Hack'])
            ->assertForbidden();

        // Producer 2 tries to delete farm 1
        $this->actingAs($producer2)
            ->deleteJson("/api/producer/farms/{$farm1->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('farms', ['id' => $farm1->id, 'name' => 'Exploitation Producteur 1']);
    }

    public function test_web_routes_for_farm_crud(): void
    {
        $producerUser = User::factory()->create(['role' => 'producer', 'status' => 'active']);
        $producerProfile = ProducerProfile::create(['user_id' => $producerUser->id, 'producer_type' => 'individual']);

        // 1. Index
        $this->actingAs($producerUser)->get(route('producer.farms.index'))->assertOk();

        // 2. Create form
        $this->actingAs($producerUser)->get(route('producer.farms.create'))->assertOk();

        // 3. Store
        $response = $this->actingAs($producerUser)->post(route('producer.farms.store'), [
            'name' => 'Ferme Web',
            'province' => 'Kayanza',
            'commune' => 'Gatara',
        ]);
        $response->assertRedirect(route('producer.farms.index'))->assertSessionHas('success');
        $farm = Farm::where('name', 'Ferme Web')->first();
        $this->assertNotNull($farm);

        // 4. Show
        $this->actingAs($producerUser)->get(route('producer.farms.show', $farm))->assertOk();

        // 5. Edit form
        $this->actingAs($producerUser)->get(route('producer.farms.edit', $farm))->assertOk();

        // 6. Update
        $putResponse = $this->actingAs($producerUser)->put(route('producer.farms.update', $farm), [
            'name' => 'Ferme Web Modifiée',
            'province' => 'Kayanza',
        ]);
        $putResponse->assertRedirect(route('producer.farms.show', $farm))->assertSessionHas('success');
        $this->assertDatabaseHas('farms', ['id' => $farm->id, 'name' => 'Ferme Web Modifiée']);

        // 7. Delete
        $deleteResponse = $this->actingAs($producerUser)->delete(route('producer.farms.destroy', $farm));
        $deleteResponse->assertRedirect(route('producer.farms.index'))->assertSessionHas('success');
        $this->assertDatabaseMissing('farms', ['id' => $farm->id]);
    }
}
