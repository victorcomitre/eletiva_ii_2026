<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * SEEDER: DatabaseSeeder
 *
 * Este é o seeder PRINCIPAL do Laravel — é ele que roda quando você executa:
 * php artisan db:seed
 *
 * Ele chama os outros seeders NA ORDEM CORRETA de dependência:
 * 1° Users     → precisa existir antes de criar reservas
 * 2° Categories → precisa existir antes de criar veículos
 * 3° Vehicles   → precisa de categories + será referenciado por reservas
 * 4° Reservations → precisa de users + vehicles
 *
 * IMPORTANTE: Substitua o conteúdo do arquivo existente em
 * database/seeders/DatabaseSeeder.php pelo conteúdo deste arquivo.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            VehicleSeeder::class,
            ReservationSeeder::class,
        ]);
    }
}
