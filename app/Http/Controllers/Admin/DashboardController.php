<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_vehicles'     => Vehicle::count(),
            'available_vehicles' => Vehicle::where('is_available', true)->count(),
            'total_reservations' => Reservation::count(),
            'pending_reservations' => Reservation::where('status', 'pending')->count(),
            'active_reservations'  => Reservation::where('status', 'active')->count(),
            'total_clients'      => User::where('role', 'client')->count(),
            'total_categories'   => Category::count(),
            'revenue'            => Reservation::whereIn('status', ['completed', 'active'])->sum('total_price'),
        ];

        $recent_reservations = Reservation::with(['user', 'vehicle'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_reservations'));
    }
}
