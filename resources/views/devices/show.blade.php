<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ $device->name }}
            </h2>
            <a href="/devices"
               class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                Volver al listado
            </a>
        </div>
    </x-slot>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('device_api_token'))
                <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                    <p class="font-semibold">Token API del dispositivo (guardalo):</p>
                    <code class="mt-1 inline-block rounded bg-amber-100 px-2 py-1">{{ session('device_api_token') }}</code>
                </div>
            @endif

            <div class="grid gap-4 lg:grid-cols-[280px_1fr]">
                <aside class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Resumen</h3>
                    <dl class="mt-3 space-y-2 text-sm">
                        <div>
                            <dt class="text-slate-500">IMEI</dt>
                            <dd class="font-medium text-slate-900">{{ $device->imei }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Placa</dt>
                            <dd class="font-medium text-slate-900">{{ $device->vehicle_plate ?: 'Sin placa' }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Estado</dt>
                            <dd>
                                <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $device->active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    {{ $device->active ? 'Activo' : 'Inactivo' }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Ubicaciones cargadas</dt>
                            <dd class="font-medium text-slate-900">{{ $locations->count() }}</dd>
                        </div>
                    </dl>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <a href="/devices/{{ $device->id }}/edit"
                           class="rounded-md border border-amber-300 px-3 py-1.5 text-sm font-medium text-amber-700 hover:bg-amber-50">
                            Editar
                        </a>
                        <form method="POST" action="/devices/{{ $device->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="rounded-md border border-rose-300 px-3 py-1.5 text-sm font-medium text-rose-700 hover:bg-rose-50"
                                    onclick="return confirm('Seguro que quieres eliminar este dispositivo?')">
                                Eliminar
                            </button>
                        </form>
                    </div>
                </aside>

                <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                    @if ($locations->isEmpty())
                        <p class="rounded-md border border-dashed border-slate-300 p-6 text-center text-slate-600">
                            Este camion no tiene ubicaciones registradas todavia.
                        </p>
                    @endif

                    <!-- map container: ensure it has a height, fallback if tailwind class not generated -->
    <style> #map { height:520px; } </style>
    <div id="map" class="h-[520px] rounded-lg"></div>
                </section>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        const locations = @json($locations);
        console.log('locations data from blade:', locations);

        const defaultCenter = [19.4326, -99.1332];
        const map = L.map('map').setView(defaultCenter, 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        if (locations.length > 0) {
            const points = locations.map(loc => [Number(loc.latitude), Number(loc.longitude)]);
            const routeLine = L.polyline(points, { color: '#1e293b', weight: 4, opacity: 0.8 }).addTo(map);

            points.forEach((point, index) => {
                const loc = locations[index];
                L.marker(point)
                    .addTo(map)
                    .bindPopup(`Velocidad: ${loc.speed} km/h<br>Hora: ${loc.recorded_at}`);
            });

            map.fitBounds(routeLine.getBounds(), { padding: [25, 25] });
        }
    </script>
</x-app-layout>
