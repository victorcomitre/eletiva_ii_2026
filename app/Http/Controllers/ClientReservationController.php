<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientReservationController extends Controller
{
    public function index()
    {
        $reservations = Auth::user()
            ->reservations()
            ->with('vehicle.category')
            ->latest()
            ->paginate(10);

        return view('client.reservations.index', compact('reservations'));
    }

    public function create(Vehicle $vehicle)
    {
        return view('client.reservations.create', compact('vehicle'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id'  => 'required|exists:vehicles,id',
            'pickup_date' => 'required|date|after_or_equal:today',
            'return_date' => 'required|date|after:pickup_date',
            'notes'       => 'nullable|string|max:500',
        ]);

        $vehicle = Vehicle::findOrFail($validated['vehicle_id']);

        if (!$vehicle->is_available) {
            return back()->with('error', 'Este veículo não está disponível.');
        }

        if (!$vehicle->isAvailableForPeriod($validated['pickup_date'], $validated['return_date'])) {
            return back()->with('error', 'Veículo indisponível para o período selecionado.');
        }

        $reservation = new Reservation($validated);
        $reservation->user_id = Auth::id();
        $reservation->status  = 'pending';
        $reservation->calculateTotals($vehicle->daily_price);
        $reservation->save();

        return redirect()->route('client.reservations')
            ->with('success', 'Reserva criada com sucesso! Aguarde a confirmação.');
    }

    public function cancel(Reservation $reservation)
    {
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$reservation->canBeCancelledByClient()) {
            return back()->with('error', 'Esta reserva não pode ser cancelada.');
        }

        $reservation->update(['status' => 'cancelled']);

        return back()->with('success', 'Reserva cancelada com sucesso.');
    }
}
