<?php

namespace Database\Seeders;

use App\Models\Device;
use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Seeder;

class TransportDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@transport.local'],
            [
                'name' => 'Admin',
                'password' => 'password',
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        $operatorOne = User::updateOrCreate(
            ['email' => 'operador1@transport.local'],
            [
                'name' => 'Operador 1',
                'password' => 'password',
                'is_admin' => false,
                'email_verified_at' => now(),
            ]
        );

        $operatorTwo = User::updateOrCreate(
            ['email' => 'operador2@transport.local'],
            [
                'name' => 'Operador 2',
                'password' => 'password',
                'is_admin' => false,
                'email_verified_at' => now(),
            ]
        );

        $seededDevices = [];

        for ($i = 1; $i <= 5; $i++) {
            $seededDevices[] = $this->upsertTruck($operatorOne, $i);
        }

        for ($i = 6; $i <= 10; $i++) {
            $seededDevices[] = $this->upsertTruck($operatorTwo, $i);
        }

        if ($this->command) {
            $this->command->info('Usuarios demo creados/actualizados:');
            $this->command->line('- admin@transport.local / password (admin)');
            $this->command->line('- operador1@transport.local / password (5 camiones)');
            $this->command->line('- operador2@transport.local / password (5 camiones)');
            $this->command->newLine();
            $this->command->info('Tokens API de camiones (header X-Device-Token):');

            foreach ($seededDevices as $seededDevice) {
                $device = $seededDevice['device'];
                $plainToken = $seededDevice['token'];
                $locationsCount = $seededDevice['locations_count'];

                $this->command->line(
                    sprintf(
                        '- %s (ID %d, IMEI %s, duenio: %s, ubicaciones: %d) => %s',
                        $device->name,
                        $device->id,
                        $device->imei,
                        $device->user?->name ?? 'N/A',
                        $locationsCount,
                        $plainToken
                    )
                );
            }
        }

    }

    /**
     * @return array{device: Device, token: string, locations_count: int}
     */
    private function upsertTruck(User $owner, int $truckNumber): array
    {
        $plainToken = sprintf('local-truck-%02d-token', $truckNumber);
        $imei = sprintf('860000000000%03d', $truckNumber);

        $device = Device::updateOrCreate(
            ['imei' => $imei],
            [
                'user_id' => $owner->id,
                'name' => "Camion {$truckNumber}",
                'vehicle_plate' => sprintf('TRK-%03d', $truckNumber),
                'active' => true,
                'api_token_hash' => Device::hashApiToken($plainToken),
            ]
        );

        $locationsCount = $this->seedMexicanLocations($device, $truckNumber);

        return [
            'device' => $device->loadMissing('user:id,name'),
            'token' => $plainToken,
            'locations_count' => $locationsCount,
        ];
    }

    private function seedMexicanLocations(Device $device, int $truckNumber): int
    {
        $mexicanCities = [
            ['name' => 'CDMX', 'lat' => 19.432608, 'lng' => -99.133209],
            ['name' => 'Guadalajara', 'lat' => 20.659699, 'lng' => -103.349609],
            ['name' => 'Monterrey', 'lat' => 25.686614, 'lng' => -100.316113],
            ['name' => 'Puebla', 'lat' => 19.041440, 'lng' => -98.206273],
            ['name' => 'Queretaro', 'lat' => 20.588793, 'lng' => -100.389888],
            ['name' => 'Merida', 'lat' => 20.967370, 'lng' => -89.592586],
            ['name' => 'Leon', 'lat' => 21.122020, 'lng' => -101.680500],
            ['name' => 'Tijuana', 'lat' => 32.514947, 'lng' => -117.038247],
            ['name' => 'Cancun', 'lat' => 21.161908, 'lng' => -86.851528],
            ['name' => 'Oaxaca', 'lat' => 17.073184, 'lng' => -96.726588],
        ];

        $city = $mexicanCities[($truckNumber - 1) % count($mexicanCities)];
        $totalPoints = 25;
        $startAt = now()->subHours(4);

        $device->locations()->delete();

        for ($i = 0; $i < $totalPoints; $i++) {
            $noiseLat = mt_rand(-2500, 2500) / 100000;
            $noiseLng = mt_rand(-2500, 2500) / 100000;
            $routeLat = ($i - 12) * 0.0012;
            $routeLng = sin($i / 3) * 0.01;

            Location::create([
                'device_id' => $device->id,
                'latitude' => round($city['lat'] + $routeLat + $noiseLat, 7),
                'longitude' => round($city['lng'] + $routeLng + $noiseLng, 7),
                'speed' => mt_rand(15, 95),
                'recorded_at' => $startAt->copy()->addMinutes($i * 10),
            ]);
        }

        return $totalPoints;
    }
}
