<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Dispositivos
            </h2>
            <a href="/devices/create"
               class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
                Crear nuevo
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @if ($devices->isEmpty())
                <div class="rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-600">
                    No tienes dispositivos registrados.
                </div>
            @else
                <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                    @foreach($devices as $d)
                        <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-lg font-semibold text-slate-900">
                                        {{ $d->name }}
                                    </h3>
                                    <p class="text-sm text-slate-600">IMEI: {{ $d->imei }}</p>
                                    <p class="text-sm text-slate-600">
                                        Placa: {{ $d->vehicle_plate ?: 'Sin placa' }}
                                    </p>
                                    @if(auth()->user()->isAdmin())
                                        <p class="text-sm text-slate-600">
                                            Usuario: {{ $d->user?->name ?? 'Sin asignar' }}
                                        </p>
                                    @endif
                                </div>
                                <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $d->active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    {{ $d->active ? 'Activo' : 'Inactivo' }}
                                </span>
                            </div>

                            <div class="mt-4 flex flex-wrap gap-2">
                                <a href="/devices/{{ $d->id }}"
                                   class="rounded-md border border-slate-300 px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-100">
                                    Ver mapa
                                </a>
                                <a href="/devices/{{ $d->id }}/edit"
                                   class="rounded-md border border-amber-300 px-3 py-1.5 text-sm font-medium text-amber-700 hover:bg-amber-50">
                                    Editar
                                </a>
                                <form method="POST" action="/devices/{{ $d->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="rounded-md border border-rose-300 px-3 py-1.5 text-sm font-medium text-rose-700 hover:bg-rose-50"
                                            onclick="return confirm('Seguro que quieres eliminar este dispositivo?')">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
