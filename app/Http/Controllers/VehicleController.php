<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Category;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehicle::with('category')->where('is_available', true);

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('brand', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%");
            });
        }

        if ($request->filled('sort')) {
            match ($request->sort) {
                'price_asc'  => $query->orderBy('daily_price', 'asc'),
                'price_desc' => $query->orderBy('daily_price', 'desc'),
                'newest'     => $query->orderBy('year', 'desc'),
                default      => $query->latest(),
            };
        } else {
            $query->latest();
        }

        $vehicles   = $query->paginate(12);
        $categories = Category::orderBy('name')->get();

        return view('vehicles.index', compact('vehicles', 'categories'));
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['category', 'reviews.user']);
        return view('vehicles.show', compact('vehicle'));
    }
}
