<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show the main dashboard with a few high‑level device metrics.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $deviceQuery = Device::query();

        if (! $user->isAdmin()) {
            $deviceQuery->where('user_id', $user->id);
        }

        $total = (clone $deviceQuery)->count();
        $active = (clone $deviceQuery)->where('active', true)->count();
        $inactive = $total - $active;

        $recent = (clone $deviceQuery)
            ->latest('id')
            ->limit(5)
            ->get();

        $perUser = null;
        if ($user->isAdmin()) {
            // show devices grouped by owner (useful for admins)
            $perUser = Device::selectRaw('user_id, count(*) as count')
                ->groupBy('user_id')
                ->with('user:id,name')
                ->get();
        }

        return view('dashboard', compact('total', 'active', 'inactive', 'recent', 'perUser'));
    }
}
