<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DeviceController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Device::class);

        $user = auth()->user();
        $query = Device::query();

        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        $devices = $query
            ->with('user:id,name')
            ->orderByDesc('id')
            ->get();

        return view('devices.index', compact('devices'));
    }

    public function create()
    {
        $this->authorize('create', Device::class);

        return view('devices.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Device::class);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'imei' => ['required', 'string', 'max:255', 'unique:devices,imei'],
            'vehicle_plate' => ['nullable', 'string', 'max:50'],
        ]);

        $plainApiToken = Str::random(40);

        $device = Device::create([
            ...$data,
            'user_id' => auth()->id(),
            'api_token_hash' => Device::hashApiToken($plainApiToken),
        ]);

        return redirect("/devices/{$device->id}")
            ->with('device_api_token', $plainApiToken);
    }

    public function edit(Device $device)
    {
        $this->authorize('update', $device);

        return view('devices.edit', compact('device'));
    }

    public function update(Request $request, Device $device)
    {
        $this->authorize('update', $device);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'imei' => [
                'required',
                'string',
                'max:255',
                Rule::unique('devices', 'imei')->ignore($device->id),
            ],
            'vehicle_plate' => ['nullable', 'string', 'max:50'],
            'active' => ['nullable', 'boolean'],
        ]);

        $device->update([
            'name' => $data['name'],
            'imei' => $data['imei'],
            'vehicle_plate' => $data['vehicle_plate'] ?? null,
            'active' => (bool) ($data['active'] ?? false),
        ]);

        return redirect("/devices/{$device->id}")
            ->with('status', 'Dispositivo actualizado correctamente.');
    }

    public function destroy(Device $device)
    {
        $this->authorize('delete', $device);

        $device->delete();

        return redirect('/devices')
            ->with('status', 'Dispositivo eliminado correctamente.');
    }
}
