<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::with('category')
            ->latest()
            ->paginate(15);

        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.vehicles.form', [
            'vehicle'    => new Vehicle(),
            'categories' => $categories,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateVehicle($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('vehicles', 'public');
        }

        Vehicle::create($validated);

        return redirect()->route('admin.vehicles.index')
            ->with('success', 'Veículo cadastrado com sucesso!');
    }

    public function edit(Vehicle $vehicle)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.vehicles.form', compact('vehicle', 'categories'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $this->validateVehicle($request, $vehicle->id);

        if ($request->hasFile('image')) {
            if ($vehicle->image) {
                Storage::disk('public')->delete($vehicle->image);
            }
            $validated['image'] = $request->file('image')->store('vehicles', 'public');
        }

        $vehicle->update($validated);

        return redirect()->route('admin.vehicles.index')
            ->with('success', 'Veículo atualizado com sucesso!');
    }

    public function destroy(Vehicle $vehicle)
    {
        if ($vehicle->reservations()->whereIn('status', ['pending', 'confirmed', 'active'])->count() > 0) {
            return back()->with('error', 'Não é possível excluir veículo com reservas ativas.');
        }

        if ($vehicle->image) {
            Storage::disk('public')->delete($vehicle->image);
        }

        $vehicle->delete();

        return redirect()->route('admin.vehicles.index')
            ->with('success', 'Veículo excluído com sucesso!');
    }

    private function validateVehicle(Request $request, ?int $vehicleId = null): array
    {
        return $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'brand'            => 'required|string|max:100',
            'model'            => 'required|string|max:100',
            'year'             => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'plate'            => 'required|string|max:10|unique:vehicles,plate,' . $vehicleId,
            'color'            => 'required|string|max:50',
            'daily_price'      => 'required|numeric|min:1',
            'image'            => 'nullable|image|max:2048',
            'doors'            => 'required|integer|min:2|max:5',
            'seats'            => 'required|integer|min:2|max:9',
            'transmission'     => 'required|in:manual,automatic',
            'air_conditioning' => 'sometimes|boolean',
            'fuel_type'        => 'required|in:gasoline,ethanol,flex,diesel,electric',
            'is_available'     => 'sometimes|boolean',
        ]);
    }
}
