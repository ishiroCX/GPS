<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DeviceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Device::class);

        $user = $request->user();
        $query = Device::query()->with('user:id,name,email');

        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        $devices = $query->orderByDesc('id')->get();

        return response()->json([
            'data' => $devices,
        ]);
    }

    public function show(Request $request, Device $device): JsonResponse
    {
        $this->authorize('view', $device);

        $device->loadMissing('user:id,name,email');

        return response()->json([
            'data' => $device,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Device::class);

        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'imei' => ['required', 'string', 'max:255', 'unique:devices,imei'],
            'vehicle_plate' => ['nullable', 'string', 'max:50'],
            'active' => ['nullable', 'boolean'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $plainApiToken = Str::random(40);
        $ownerId = $user->isAdmin() ? ($data['user_id'] ?? $user->id) : $user->id;

        $device = Device::create([
            'user_id' => $ownerId,
            'name' => $data['name'],
            'imei' => $data['imei'],
            'vehicle_plate' => $data['vehicle_plate'] ?? null,
            'active' => $data['active'] ?? true,
            'api_token_hash' => Device::hashApiToken($plainApiToken),
        ]);

        $device->loadMissing('user:id,name,email');

        return response()->json([
            'message' => 'Device created successfully',
            'data' => $device,
            'api_token' => $plainApiToken,
        ], 201);
    }

    public function update(Request $request, Device $device): JsonResponse
    {
        $this->authorize('update', $device);

        $user = $request->user();

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'imei' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('devices', 'imei')->ignore($device->id),
            ],
            'vehicle_plate' => ['nullable', 'string', 'max:50'],
            'active' => ['sometimes', 'boolean'],
            'user_id' => ['sometimes', 'integer', 'exists:users,id'],
        ]);

        if (! $user->isAdmin()) {
            unset($data['user_id']);
        }

        $device->update($data);
        $device->loadMissing('user:id,name,email');

        return response()->json([
            'message' => 'Device updated successfully',
            'data' => $device,
        ]);
    }

    public function destroy(Device $device): JsonResponse
    {
        $this->authorize('delete', $device);

        $device->delete();

        return response()->json([
            'message' => 'Device deleted successfully',
        ]);
    }
}
