<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_counts_for_regular_user(): void
    {
        $user = User::factory()->create();
        // create devices for this user and others
        for ($i = 1; $i <= 3; $i++) {
            $this->createDevice($user, 100 + $i, true);
        }
        for ($i = 1; $i <= 2; $i++) {
            $this->createDevice($user, 200 + $i, false);
        }
        // other users' devices; keep one so we can assert it is not shown
        $other = User::factory()->create();
        $otherDevice = $this->createDevice($other, 300, true);
        for ($i = 2; $i <= 4; $i++) {
            $this->createDevice($other, 300 + $i, true);
        }

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Totales');
        $response->assertSee('3'); // active
        $response->assertSee('2'); // inactive
        // ensure at least one foreign device name is not present
        $response->assertDontSee($otherDevice->name);
    }

    public function test_dashboard_api_returns_json_for_admin(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        for ($i = 1; $i <= 5; $i++) {
            $this->createDevice($admin, 400 + $i, true);
        }

        $response = $this->actingAs($admin)->getJson('/api/dashboard');

        $response->assertOk()
            ->assertJsonStructure(['data' => ['total', 'active', 'inactive', 'recent', 'by_user']]);

        $this->assertEquals(5, $response->json('data.total'));
    }

    public function test_dashboard_api_filters_for_normal_user(): void
    {
        $user = User::factory()->create();
        for ($i = 1; $i <= 2; $i++) {
            $this->createDevice($user, 500 + $i, true);
        }
        // other users
        for ($i = 1; $i <= 3; $i++) {
            $this->createDevice(User::factory()->create(), 600 + $i, true);
        }

        $response = $this->actingAs($user)->getJson('/api/dashboard');
        $response->assertOk();
        $this->assertEquals(2, $response->json('data.total'));
        $this->assertArrayNotHasKey('by_user', $response->json('data'));
    }

    private function createDevice(User $owner, int $index, bool $active = true): Device
    {
        $token = "test-token-{$index}";

        return Device::create([
            'user_id' => $owner->id,
            'name' => "Camion Test {$index}",
            'imei' => sprintf('990000000000%03d', $index),
            'api_token_hash' => Device::hashApiToken($token),
            'vehicle_plate' => sprintf('TST-%03d', $index),
            'active' => $active,
        ]);
    }
}
