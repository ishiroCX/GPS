<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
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
            ->get(['id', 'name', 'user_id']);

        $data = [
            'total' => $total,
            'active' => $active,
            'inactive' => $inactive,
            'recent' => $recent,
        ];

        if ($user->isAdmin()) {
            $data['by_user'] = Device::selectRaw('user_id, count(*) as count')
                ->groupBy('user_id')
                ->with('user:id,name')
                ->get();
        }

        return response()->json(['data' => $data]);
    }
}
