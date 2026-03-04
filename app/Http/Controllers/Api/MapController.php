<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $deviceQuery = Device::query();
        if (! $user->isAdmin()) {
            $deviceQuery->where('user_id', $user->id);
        }

        $devices = $deviceQuery->with(['locations' => function ($q) {
            $q->latest('recorded_at')->limit(1);
        }])->get();

        $data = $devices->map(function ($device) {
            $loc = $device->locations->first();
            if (! $loc) {
                return null;
            }

            return [
                'id' => $device->id,
                'name' => $device->name,
                'latitude' => $loc->latitude,
                'longitude' => $loc->longitude,
            ];
        })->filter()->values();

        return response()->json(['data' => $data]);
    }
}
