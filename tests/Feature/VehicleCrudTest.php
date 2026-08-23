<?php

namespace Tests\Feature;

use App\Models\TransporterProfile;
use App\Models\TransportVehicule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VehicleCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_transporter_can_create_read_update_and_delete_own_vehicle_via_api(): void
    {
        $user = $this->transporter();

        // 1. Create
        $response = $this->actingAs($user)->postJson('/api/transporter/vehicles', [
            'vehicle_type' => 'Camion Isuzu 10T',
            'registration_number' => 'IT-4589-B',
            'capacity' => 10.0,
            'capacity_unit' => 'Tonnes',
            'brand' => 'Isuzu',
            'model' => 'Forward',
            'year' => 2020,
            'status' => 'active',
        ]);
        $response->assertCreated()->assertJsonPath('message', 'Véhicule ajouté avec succès.');
        $vehicle = TransportVehicule::where('registration_number', 'IT-4589-B')->firstOrFail();
        $this->assertSame($user->transporterProfile->id, $vehicle->transporter_id);

        // 2. Read
        $this->actingAs($user)->getJson('/api/transporter/vehicles')->assertOk();
        $this->actingAs($user)->getJson('/api/transporter/vehicles/' . $vehicle->id)
            ->assertOk()
            ->assertJsonPath('registration_number', 'IT-4589-B');

        // 3. Update
        $this->actingAs($user)->putJson('/api/transporter/vehicles/' . $vehicle->id, [
            'vehicle_type' => 'Camion Isuzu 12T',
            'registration_number' => 'IT-4589-B',
            'capacity' => 12.0,
            'capacity_unit' => 'Tonnes',
            'status' => 'active',
        ])->assertOk()->assertJsonPath('message', 'Véhicule modifié avec succès.');
        $this->assertDatabaseHas('transport_vehicules', ['id' => $vehicle->id, 'capacity' => 12.0]);

        // 4. Delete
        $this->actingAs($user)->deleteJson('/api/transporter/vehicles/' . $vehicle->id)
            ->assertOk()
            ->assertJsonPath('message', 'Véhicule supprimé avec succès.');
        $this->assertDatabaseMissing('transport_vehicules', ['id' => $vehicle->id]);
    }

    public function test_vehicle_creation_validates_required_fields_and_uniqueness(): void
    {
        $user = $this->transporter();
        $this->actingAs($user)->postJson('/api/transporter/vehicles', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['vehicle_type', 'registration_number', 'capacity', 'capacity_unit', 'status']);

        // Test registration uniqueness
        TransportVehicule::create([
            'transporter_id' => $user->transporterProfile->id,
            'vehicle_type' => 'Camionnette',
            'registration_number' => 'DUPL-001',
            'capacity' => 2.5,
            'capacity_unit' => 'Tonnes',
            'status' => 'active',
        ]);

        $this->actingAs($user)->postJson('/api/transporter/vehicles', [
            'vehicle_type' => 'Camion',
            'registration_number' => 'DUPL-001',
            'capacity' => 5.0,
            'capacity_unit' => 'Tonnes',
            'status' => 'active',
        ])->assertUnprocessable()->assertJsonValidationErrors(['registration_number']);
    }

    public function test_transporter_cannot_read_update_or_delete_another_transporters_vehicle(): void
    {
        $owner = $this->transporter();
        $intruder = $this->transporter();

        $vehicle = TransportVehicule::create([
            'transporter_id' => $owner->transporterProfile->id,
            'vehicle_type' => 'Fourgonnette',
            'registration_number' => 'OWNER-777',
            'capacity' => 1.5,
            'capacity_unit' => 'Tonnes',
            'status' => 'active',
        ]);

        $this->actingAs($intruder)->getJson('/api/transporter/vehicles/' . $vehicle->id)->assertForbidden();
        $this->actingAs($intruder)->putJson('/api/transporter/vehicles/' . $vehicle->id, ['vehicle_type' => 'Hack'])->assertForbidden();
        $this->actingAs($intruder)->deleteJson('/api/transporter/vehicles/' . $vehicle->id)->assertForbidden();
        $this->assertDatabaseHas('transport_vehicules', ['id' => $vehicle->id, 'registration_number' => 'OWNER-777']);
    }

    public function test_transporter_can_manage_vehicles_via_web_interfaces(): void
    {
        $user = $this->transporter();

        // 1. Index
        $this->actingAs($user)->get(route('transporter.vehicles.index'))->assertOk();

        // 2. Create form
        $this->actingAs($user)->get(route('transporter.vehicles.create'))->assertOk();

        // 3. Store
        $postResponse = $this->actingAs($user)->post(route('transporter.vehicles.store'), [
            'vehicle_type' => 'Pick-up Toyota',
            'registration_number' => 'TOY-9988',
            'capacity' => 1.8,
            'capacity_unit' => 'Tonnes',
            'brand' => 'Toyota',
            'model' => 'Hilux',
            'year' => 2021,
            'status' => 'active',
        ]);
        $postResponse->assertRedirect(route('transporter.vehicles.index'))->assertSessionHas('success');
        $vehicle = TransportVehicule::where('registration_number', 'TOY-9988')->firstOrFail();

        // 4. Show
        $this->actingAs($user)->get(route('transporter.vehicles.show', $vehicle))->assertOk()->assertSee('TOY-9988');

        // 5. Edit form
        $this->actingAs($user)->get(route('transporter.vehicles.edit', $vehicle))->assertOk();

        // 6. Update
        $putResponse = $this->actingAs($user)->put(route('transporter.vehicles.update', $vehicle), [
            'vehicle_type' => 'Pick-up Toyota 4x4',
            'registration_number' => 'TOY-9988',
            'capacity' => 2.0,
            'capacity_unit' => 'Tonnes',
            'status' => 'active',
        ]);
        $putResponse->assertRedirect(route('transporter.vehicles.show', $vehicle))->assertSessionHas('success');
        $this->assertDatabaseHas('transport_vehicules', ['id' => $vehicle->id, 'vehicle_type' => 'Pick-up Toyota 4x4']);

        // 7. Delete
        $deleteResponse = $this->actingAs($user)->delete(route('transporter.vehicles.destroy', $vehicle));
        $deleteResponse->assertRedirect(route('transporter.vehicles.index'))->assertSessionHas('success');
        $this->assertDatabaseMissing('transport_vehicules', ['id' => $vehicle->id]);
    }

    private function transporter(): User
    {
        $user = User::factory()->create(['role' => 'transporter']);
        TransporterProfile::create(['user_id' => $user->id]);
        return $user->load('transporterProfile');
    }
}
