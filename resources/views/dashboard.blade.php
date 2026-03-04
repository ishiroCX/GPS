<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Home
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
<!-- header card with lighter indigo gradient and darker text for readability -->
            <section class="rounded-2xl border border-slate-200 bg-gradient-to-r from-indigo-400 to-indigo-200 p-6 shadow-lg">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-900">Panel principal</p>
                <h3 class="mt-2 text-2xl font-semibold text-slate-900">Gestión de transporte</h3>
                <p class="mt-2 text-slate-800">
                    Bienvenido, {{ auth()->user()->name }}. Desde aquí puedes entrar al listado o crear nuevos dispositivos.
                </p>
            </section>

            <!-- statistics section -->
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h4 class="text-lg font-semibold text-slate-900">Resumen de dispositivos</h4>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="text-center">
                        <p class="text-sm text-slate-500 uppercase">Totales</p>
                        <p class="mt-1 text-xl font-bold text-slate-900">{{ $total ?? '‑' }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-sm text-slate-500 uppercase">Activos</p>
                        <p class="mt-1 text-xl font-bold text-green-600">{{ $active ?? '‑' }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-sm text-slate-500 uppercase">Inactivos</p>
                        <p class="mt-1 text-xl font-bold text-red-600">{{ $inactive ?? '‑' }}</p>
                    </div>
                </div>

                @if(! empty($perUser))
                    <div class="mt-6">
                        <p class="text-sm text-slate-500">Dispositivos por usuario</p>
                        <ul class="mt-2 space-y-1">
                            @foreach($perUser as $row)
                                <li class="text-sm text-slate-700">
                                    {{ $row->user->name }}: {{ $row->count }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(! empty($recent) && $recent->isNotEmpty())
                    <div class="mt-6">
                        <p class="text-sm text-slate-500">Últimos añadidos</p>
                        <ol class="mt-1 list-decimal list-inside text-slate-700">
                            @foreach($recent as $device)
                                <li>{{ $device->name }}</li>
                            @endforeach
                        </ol>
                    </div>
                @endif
            </section>

            <section class="grid gap-4 md:grid-cols-2">
                <article class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h4 class="text-lg font-semibold text-slate-900">Ver dispositivos</h4>
                    <p class="mt-2 text-sm text-slate-700">
                        Consulta el listado de camiones, su estado y acceso al mapa.
                    </p>
                    <div class="mt-4 space-x-2">
                        <a href="/devices"
                           class="inline-flex rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-400">
                            Ir al listado
                        </a>
                        <a href="/map"
                           class="inline-flex rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-400">
                            Ver mapa general
                        </a>
                    </div>
                </article>

                <article class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h4 class="text-lg font-semibold text-slate-900">Crear nuevo dispositivo</h4>
                    <p class="mt-2 text-sm text-slate-600">
                        Registra un camion nuevo con nombre, IMEI y placa.
                    </p>
                    <a href="/devices/create"
                       class="mt-10 inline-flex rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-400">
                        Crear dispositivo
                    </a>
                </article>
            </section>
        </div>
    </div>
</x-app-layout>
