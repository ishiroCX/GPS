<?php

namespace Tests\Feature\Api;

use App\Models\Device;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeviceLocationHistoryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_list_locations_with_pagination(): void
    {
        $owner = User::factory()->create();
        $device = $this->createDevice($owner, 1);
        $this->createLocations($device);

        $response = $this
            ->actingAs($owner)
            ->getJson("/api/devices/{$device->id}/locations?per_page=2");

        $response->assertOk();
        $response->assertJsonPath('device.id', $device->id);
        $response->assertJsonPath('locations.per_page', 2);
        $response->assertJsonCount(2, 'locations.data');
    }

    public function test_owner_cannot_list_other_user_device_locations(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $device = $this->createDevice($owner, 2);
        $this->createLocations($device);

        $response = $this
            ->actingAs($otherUser)
            ->getJson("/api/devices/{$device->id}/locations");

        $response->assertForbidden();
    }

    public function test_admin_can_list_any_device_locations(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $owner = User::factory()->create();
        $device = $this->createDevice($owner, 3);
        $this->createLocations($device);

        $response = $this
            ->actingAs($admin)
            ->getJson("/api/devices/{$device->id}/locations");

        $response->assertOk();
        $response->assertJsonPath('device.id', $device->id);
    }

    public function test_locations_can_be_filtered_by_date_range(): void
    {
        $owner = User::factory()->create();
        $device = $this->createDevice($owner, 4);

        Location::create([
            'device_id' => $device->id,
            'latitude' => 19.4326,
            'longitude' => -99.1332,
            'speed' => 20,
            'recorded_at' => '2026-01-01 10:00:00',
        ]);

        Location::create([
            'device_id' => $device->id,
            'latitude' => 19.4426,
            'longitude' => -99.1432,
            'speed' => 30,
            'recorded_at' => '2026-01-02 10:00:00',
        ]);

        Location::create([
            'device_id' => $device->id,
            'latitude' => 19.4526,
            'longitude' => -99.1532,
            'speed' => 40,
            'recorded_at' => '2026-01-03 10:00:00',
        ]);

        $response = $this
            ->actingAs($owner)
            ->getJson(
                "/api/devices/{$device->id}/locations?from=2026-01-02%2000:00:00&to=2026-01-02%2023:59:59"
            );

        $response->assertOk();
        $response->assertJsonCount(1, 'locations.data');
        $response->assertJsonPath('locations.data.0.speed', 30);
    }

    private function createDevice(User $owner, int $index): Device
    {
        return Device::create([
            'user_id' => $owner->id,
            'name' => "Camion Historial {$index}",
            'imei' => sprintf('970000000000%03d', $index),
            'api_token_hash' => Device::hashApiToken("history-token-{$index}"),
            'vehicle_plate' => sprintf('HIS-%03d', $index),
            'active' => true,
        ]);
    }

    private function createLocations(Device $device): void
    {
        for ($i = 1; $i <= 3; $i++) {
            Location::create([
                'device_id' => $device->id,
                'latitude' => 19.4326 + ($i / 100),
                'longitude' => -99.1332 - ($i / 100),
                'speed' => 20 + $i,
                'recorded_at' => now()->subMinutes($i * 5),
            ]);
        }
    }
}
