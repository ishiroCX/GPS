<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\Request;

class MapController extends Controller
{
    /**
     * Show a map with the latest position of every device the user can see.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $deviceQuery = Device::query();
        if (! $user->isAdmin()) {
            $deviceQuery->where('user_id', $user->id);
        }

        // eager load the single most recent location for each device
        $devices = $deviceQuery->with(['locations' => function ($q) {
            $q->latest('recorded_at')->limit(1);
        }])->get();

        $markers = $devices->map(function ($device) {
            $loc = $device->locations->first();
            if (! $loc) {
                return null;
            }

            return [
                'id' => $device->id,
                'name' => $device->name,
                'lat' => $loc->latitude,
                'lng' => $loc->longitude,
            ];
        })->filter()->values();

        return view('map', ['markers' => $markers]);
    }
}
