<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeviceAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_normal_user_only_sees_their_own_devices(): void
    {
        $user = User::factory()->create(['name' => 'Owner User']);
        $otherUser = User::factory()->create(['name' => 'Other User']);

        $ownedDevice = $this->createDevice($user, 1);
        $otherDevice = $this->createDevice($otherUser, 2);

        $response = $this
            ->actingAs($user)
            ->get('/devices');

        $response->assertOk();
        $response->assertSee($ownedDevice->name);
        $response->assertDontSee($otherDevice->name);
    }

    public function test_admin_user_sees_all_devices(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $userOne = User::factory()->create();
        $userTwo = User::factory()->create();

        $deviceOne = $this->createDevice($userOne, 3);
        $deviceTwo = $this->createDevice($userTwo, 4);

        $response = $this
            ->actingAs($admin)
            ->get('/devices');

        $response->assertOk();
        $response->assertSee($deviceOne->name);
        $response->assertSee($deviceTwo->name);
    }

    public function test_normal_user_cannot_open_other_user_device_dashboard(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $otherDevice = $this->createDevice($otherUser, 5);

        $response = $this
            ->actingAs($user)
            ->get("/devices/{$otherDevice->id}");

        $response->assertForbidden();
    }

    public function test_admin_can_open_any_device_dashboard(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $owner = User::factory()->create();
        $device = $this->createDevice($owner, 6);

        $response = $this
            ->actingAs($admin)
            ->get("/devices/{$device->id}");

        $response->assertOk();
    }

    private function createDevice(User $owner, int $index): Device
    {
        $token = "test-token-{$index}";

        return Device::create([
            'user_id' => $owner->id,
            'name' => "Camion Test {$index}",
            'imei' => sprintf('990000000000%03d', $index),
            'api_token_hash' => Device::hashApiToken($token),
            'vehicle_plate' => sprintf('TST-%03d', $index),
            'active' => true,
        ]);
    }
}
