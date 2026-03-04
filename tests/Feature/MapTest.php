<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MapTest extends TestCase
{
    use RefreshDatabase;

    public function test_map_view_requires_auth(): void
    {
        $response = $this->get('/map');
        $response->assertRedirect('/login');
    }

    public function test_regular_user_sees_only_their_device_markers(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $dev1 = Device::create([
            'user_id' => $user->id,
            'name' => 'Uno',
            'imei' => '123',
            'vehicle_plate' => 'PLT1',
            'active' => true,
        ]);
        $dev2 = Device::create([
            'user_id' => $other->id,
            'name' => 'Dos',
            'imei' => '456',
            'vehicle_plate' => 'PLT2',
            'active' => true,
        ]);

        Location::create([
            'device_id' => $dev1->id,
            'latitude' => 10,
            'longitude' => 20,
            'speed' => 0,
            'recorded_at' => now(),
        ]);

        Location::create([
            'device_id' => $dev2->id,
            'latitude' => 30,
            'longitude' => 40,
            'speed' => 0,
            'recorded_at' => now(),
        ]);

        $response = $this->actingAs($user)->get('/map');
        $response->assertOk();
        $response->assertSee('Mapa general');
        // leaflet CSS/JS should be present
        $response->assertSee('<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"', false);
        $response->assertSee('<script src="https://unpkg.com/leaflet/dist/leaflet.js"', false);
        $response->assertSee('#map { height: 24rem; }', false);

        // view output should include only the allowed device name, not the other user's
        $this->assertStringContainsString($dev1->name, $response->getContent());
        $this->assertStringNotContainsString($dev2->name, $response->getContent());
    }

    public function test_api_map_returns_markers(): void
    {
        $user = User::factory()->create(['is_admin' => true]);
        $dev = Device::create([
            'user_id' => $user->id,
            'name' => 'AdminTruck',
            'imei' => '789',
            'vehicle_plate' => 'ADM1',
            'active' => true,
        ]);
        Location::create([
            'device_id' => $dev->id,
            'latitude' => 1,
            'longitude' => 2,
            'speed' => 0,
            'recorded_at' => now(),
        ]);

        $response = $this->actingAs($user)->getJson('/api/map-locations');
        $response->assertOk();
        $response->assertJsonCount(1, 'data');
        $response->assertJsonFragment(['name' => $dev->name]);
        $response->assertJsonFragment(['latitude' => '1.0000000', 'longitude' => '2.0000000']);
    }
}
