<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeviceLocationHistoryController extends Controller
{
    public function index(Request $request, Device $device): JsonResponse
    {
        $this->authorize('view', $device);

        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:200'],
        ]);

        $query = $device->locations()->orderByDesc('recorded_at');

        if (! empty($data['from'])) {
            $query->where('recorded_at', '>=', $data['from']);
        }

        if (! empty($data['to'])) {
            $query->where('recorded_at', '<=', $data['to']);
        }

        $perPage = (int) ($data['per_page'] ?? 50);

        $locations = $query
            ->paginate($perPage)
            ->appends($request->query());

        return response()->json([
            'device' => [
                'id' => $device->id,
                'name' => $device->name,
                'imei' => $device->imei,
                'vehicle_plate' => $device->vehicle_plate,
            ],
            'filters' => [
                'from' => $data['from'] ?? null,
                'to' => $data['to'] ?? null,
                'per_page' => $perPage,
            ],
            'locations' => $locations,
        ]);
    }
}
