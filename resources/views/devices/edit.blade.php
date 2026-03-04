<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Editar dispositivo
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                @if ($errors->any())
                    <div class="mb-5 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        <p class="font-semibold">Revisa estos datos:</p>
                        <ul class="mt-2 list-disc pl-5">
                            @foreach ($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="/devices/{{ $device->id }}" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Nombre</label>
                        <input name="name"
                               value="{{ old('name', $device->name) }}"
                               class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-slate-500 focus:ring-slate-500">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">IMEI</label>
                        <input name="imei"
                               value="{{ old('imei', $device->imei) }}"
                               class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-slate-500 focus:ring-slate-500">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Placa</label>
                        <input name="vehicle_plate"
                               value="{{ old('vehicle_plate', $device->vehicle_plate) }}"
                               class="w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-slate-500 focus:ring-slate-500">
                    </div>

                    <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox"
                               name="active"
                               value="1"
                               {{ old('active', $device->active) ? 'checked' : '' }}
                               class="rounded border-slate-300 text-slate-900 focus:ring-slate-500">
                        Dispositivo activo
                    </label>

                    <div class="flex items-center gap-2 pt-2">
                        <button type="submit"
                                class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
                            Guardar cambios
                        </button>
                        <a href="/devices/{{ $device->id }}"
                           class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                            Volver
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
