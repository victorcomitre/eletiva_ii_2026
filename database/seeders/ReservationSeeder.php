<?php

namespace Database\Seeders;

use App\Models\Reservation;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

/**
 * SEEDER: ReservationSeeder
 *
 * Cria reservas de exemplo em diferentes status para popular o dashboard
 * do admin e a área "Minhas Reservas" dos clientes de teste.
 *
 * Os valores são calculados automaticamente usando o método calculateTotals().
 */
class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        $clients  = User::where('role', 'client')->get();
        $vehicles = Vehicle::all();

        // Reserva 1: Concluída (passado) — João alugou o Corolla
        $r1 = new Reservation([
            'user_id'     => $clients[0]->id,
            'vehicle_id'  => $vehicles[4]->id, // Corolla
            'pickup_date' => Carbon::now()->subDays(20),
            'return_date' => Carbon::now()->subDays(15),
            'status'      => 'completed',
            'notes'       => 'Cliente devolveu o veículo em perfeito estado.',
        ]);
        $r1->calculateTotals($vehicles[4]->daily_price);
        $r1->save();

        // Reserva 2: Em andamento (ativa agora) — Maria com o Compass
        $r2 = new Reservation([
            'user_id'     => $clients[1]->id,
            'vehicle_id'  => $vehicles[6]->id, // Compass
            'pickup_date' => Carbon::now()->subDays(2),
            'return_date' => Carbon::now()->addDays(3),
            'status'      => 'active',
        ]);
        $r2->calculateTotals($vehicles[6]->daily_price);
        $r2->save();

        // Reserva 3: Confirmada (futura) — Carlos reservou o Polo
        $r3 = new Reservation([
            'user_id'     => $clients[2]->id,
            'vehicle_id'  => $vehicles[2]->id, // Polo
            'pickup_date' => Carbon::now()->addDays(5),
            'return_date' => Carbon::now()->addDays(10),
            'status'      => 'confirmed',
        ]);
        $r3->calculateTotals($vehicles[2]->daily_price);
        $r3->save();

        // Reserva 4: Pendente — Ana quer alugar o HB20
        $r4 = new Reservation([
            'user_id'     => $clients[3]->id,
            'vehicle_id'  => $vehicles[3]->id, // HB20
            'pickup_date' => Carbon::now()->addDays(7),
            'return_date' => Carbon::now()->addDays(12),
            'status'      => 'pending',
        ]);
        $r4->calculateTotals($vehicles[3]->daily_price);
        $r4->save();

        // Reserva 5: Cancelada — Pedro desistiu do Mobi
        $r5 = new Reservation([
            'user_id'     => $clients[4]->id,
            'vehicle_id'  => $vehicles[0]->id, // Mobi
            'pickup_date' => Carbon::now()->addDays(3),
            'return_date' => Carbon::now()->addDays(6),
            'status'      => 'cancelled',
            'notes'       => 'Cliente solicitou cancelamento.',
        ]);
        $r5->calculateTotals($vehicles[0]->daily_price);
        $r5->save();

        // Reserva 6: Concluída — João também alugou o Tracker antes
        $r6 = new Reservation([
            'user_id'     => $clients[0]->id,
            'vehicle_id'  => $vehicles[8]->id, // Tracker
            'pickup_date' => Carbon::now()->subDays(40),
            'return_date' => Carbon::now()->subDays(35),
            'status'      => 'completed',
        ]);
        $r6->calculateTotals($vehicles[8]->daily_price);
        $r6->save();
    }
}
