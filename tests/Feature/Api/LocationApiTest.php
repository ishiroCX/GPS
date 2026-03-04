<?php

namespace Tests\Feature\Api;

use App\Models\Device;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocationApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_location_endpoint_requires_device_token_header(): void
    {
        $device = $this->createDeviceWithToken('valid-token-1', 1);

        $response = $this->postJson('/api/locations', $this->payload($device->id));

        $response
            ->assertStatus(401)
            ->assertJson([
                'message' => 'Missing X-Device-Token header',
            ]);
    }

    public function test_location_endpoint_rejects_invalid_device_token(): void
    {
        $device = $this->createDeviceWithToken('valid-token-2', 2);

        $response = $this
            ->withHeaders(['X-Device-Token' => 'wrong-token'])
            ->postJson('/api/locations', $this->payload($device->id));

        $response
            ->assertStatus(401)
            ->assertJson([
                'message' => 'Invalid device token',
            ]);
    }

    public function test_location_endpoint_accepts_valid_token_and_saves_location(): void
    {
        $token = 'valid-token-3';
        $device = $this->createDeviceWithToken($token, 3);
        $payload = $this->payload($device->id);

        $response = $this
            ->withHeaders(['X-Device-Token' => $token])
            ->postJson('/api/locations', $payload);

        $response
            ->assertCreated()
            ->assertJson([
                'message' => 'Location saved successfully',
            ]);

        $this->assertDatabaseHas('locations', [
            'device_id' => $device->id,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(int $deviceId): array
    {
        return [
            'device_id' => $deviceId,
            'latitude' => 19.4326,
            'longitude' => -99.1332,
            'speed' => 42.5,
            'recorded_at' => now()->toDateTimeString(),
        ];
    }

    private function createDeviceWithToken(string $token, int $index): Device
    {
        $owner = User::factory()->create();

        return Device::create([
            'user_id' => $owner->id,
            'name' => "Camion API {$index}",
            'imei' => sprintf('980000000000%03d', $index),
            'api_token_hash' => Device::hashApiToken($token),
            'vehicle_plate' => sprintf('API-%03d', $index),
            'active' => true,
        ]);
    }
}
