<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Mapa general
        </h2>
    </x-slot>

    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    @endpush

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <!-- fallback height in case Tailwind class missing -->
            <style> #map { height: 24rem; } </style>
            <div id="map" class="h-96 rounded-lg shadow-sm"></div>
        </div>
    </div>

    @push('scripts')
        <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
            console.log('map page scripts running, leaflet version', L && L.version);
            const markers = @json($markers);
            console.log('markers data', markers);

            // basic Leaflet map; assumes Leaflet CSS/JS is included in layout
            const map = L.map('map').setView([0, 0], 2);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18,
            }).addTo(map);

            if (markers.length) {
                const group = [];
                markers.forEach(m => {
                    const marker = L.marker([m.lat, m.lng]).addTo(map);
                    marker.bindPopup(`<strong>${m.name}</strong>`);
                    group.push([m.lat, m.lng]);
                });
                map.fitBounds(group);
            }
        });
    </script>
    @endpush
</x-app-layout>
