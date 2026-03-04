<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Device;

class DeviceDashboardController extends Controller
{
    public function show(Device $device)
    {
        $this->authorize('view', $device);

        $locations = $device->locations()
            ->orderByDesc('recorded_at')
            ->limit(50)
            ->get();

        return view('devices.show', compact('device', 'locations'));
    }
}
