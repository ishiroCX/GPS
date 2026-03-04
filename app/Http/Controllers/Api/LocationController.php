<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'device_id'   => ['required', 'integer', 'exists:devices,id'],
            'latitude'    => ['required', 'numeric', 'between:-90,90'],
            'longitude'   => ['required', 'numeric', 'between:-180,180'],
            'speed'       => ['nullable', 'numeric', 'min:0'],
            'recorded_at' => ['required', 'date'],
        ]);

        $plainToken = (string) $request->header('X-Device-Token', '');

        if ($plainToken === '') {
            return response()->json([
                'message' => 'Missing X-Device-Token header',
            ], 401);
        }

        $device = Device::find($data['device_id']);

        if (! $device || ! $device->matchesApiToken($plainToken)) {
            return response()->json([
                'message' => 'Invalid device token',
            ], 401);
        }

        $location = Location::create($data);

        return response()->json([
            'message' => 'Location saved successfully',
            'data' => $location
        ], 201);
    }
}
