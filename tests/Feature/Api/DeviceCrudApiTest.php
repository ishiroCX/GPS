<?php

namespace Tests\Feature\Api;

use App\Models\Device;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeviceCrudApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_normal_user_can_get_only_their_devices(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $first = $this->createDevice($owner, 1);
        $second = $this->createDevice($owner, 2);
        $third = $this->createDevice($other, 3);

        $response = $this
            ->actingAs($owner)
            ->getJson('/api/devices');

        $response->assertOk();
        $response->assertJsonCount(2, 'data');
        $response->assertJsonFragment(['id' => $first->id]);
        $response->assertJsonFragment(['id' => $second->id]);
        $response->assertJsonMissing(['id' => $third->id]);
    }

    public function test_admin_can_get_all_devices(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $ownerOne = User::factory()->create();
        $ownerTwo = User::factory()->create();

        $first = $this->createDevice($ownerOne, 4);
        $second = $this->createDevice($ownerTwo, 5);

        $response = $this
            ->actingAs($admin)
            ->getJson('/api/devices');

        $response->assertOk();
        $response->assertJsonCount(2, 'data');
        $response->assertJsonFragment(['id' => $first->id]);
        $response->assertJsonFragment(['id' => $second->id]);
    }

    public function test_normal_user_cannot_get_another_user_device(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $device = $this->createDevice($owner, 6);

        $response = $this
            ->actingAs($other)
            ->getJson("/api/devices/{$device->id}");

        $response->assertForbidden();
    }

    public function test_normal_user_create_assigns_owner_to_authenticated_user(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->postJson('/api/devices', [
                'name' => 'Nuevo Camion',
                'imei' => '123456789012345',
                'vehicle_plate' => 'NEW-001',
                'user_id' => $other->id,
            ]);

        $response->assertCreated();
        $response->assertJsonPath('data.user_id', $user->id);
        $response->assertJsonPath('data.name', 'Nuevo Camion');
        $response->assertJsonPath('message', 'Device created successfully');

        $this->assertDatabaseHas('devices', [
            'imei' => '123456789012345',
            'user_id' => $user->id,
        ]);
    }

    public function test_admin_can_update_device_owner(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $ownerOne = User::factory()->create();
        $ownerTwo = User::factory()->create();
        $device = $this->createDevice($ownerOne, 7);

        $response = $this
            ->actingAs($admin)
            ->patchJson("/api/devices/{$device->id}", [
                'name' => 'Camion Editado',
                'user_id' => $ownerTwo->id,
                'active' => false,
            ]);

        $response->assertOk();
        $response->assertJsonPath('data.name', 'Camion Editado');
        $response->assertJsonPath('data.user_id', $ownerTwo->id);
        $response->assertJsonPath('data.active', false);

        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'name' => 'Camion Editado',
            'user_id' => $ownerTwo->id,
            'active' => 0,
        ]);
    }

    public function test_normal_user_can_delete_own_device(): void
    {
        $owner = User::factory()->create();
        $device = $this->createDevice($owner, 8);

        $response = $this
            ->actingAs($owner)
            ->deleteJson("/api/devices/{$device->id}");

        $response->assertOk();
        $response->assertJsonPath('message', 'Device deleted successfully');
        $this->assertDatabaseMissing('devices', ['id' => $device->id]);
    }

    public function test_normal_user_cannot_delete_other_user_device(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $device = $this->createDevice($owner, 9);

        $response = $this
            ->actingAs($other)
            ->deleteJson("/api/devices/{$device->id}");

        $response->assertForbidden();
        $this->assertDatabaseHas('devices', ['id' => $device->id]);
    }

    private function createDevice(User $owner, int $index): Device
    {
        return Device::create([
            'user_id' => $owner->id,
            'name' => "Camion CRUD {$index}",
            'imei' => sprintf('960000000000%03d', $index),
            'api_token_hash' => Device::hashApiToken("crud-token-{$index}"),
            'vehicle_plate' => sprintf('CRD-%03d', $index),
            'active' => true,
        ]);
    }
}
