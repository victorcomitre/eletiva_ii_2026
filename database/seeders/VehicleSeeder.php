<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use App\Models\Category;
use Illuminate\Database\Seeder;

/**
 * SEEDER: VehicleSeeder
 *
 * Popula a tabela 'vehicles' com carros reais do mercado brasileiro.
 * Os preços de diária são baseados em valores praticados por locadoras reais.
 * As imagens são placeholder — você pode substituir por fotos reais depois.
 */
class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        // Busca os IDs das categorias pelo nome
        // Isso evita depender de IDs fixos (que podem mudar se a ordem de seed mudar)
        $economico = Category::where('name', 'Econômico')->first()->id;
        $compacto  = Category::where('name', 'Compacto')->first()->id;
        $sedan     = Category::where('name', 'Sedan')->first()->id;
        $suv       = Category::where('name', 'SUV')->first()->id;
        $pickup    = Category::where('name', 'Pickup')->first()->id;
        $luxo      = Category::where('name', 'Luxo')->first()->id;

        $vehicles = [
            // === ECONÔMICOS ===
            [
                'category_id'      => $economico,
                'brand'            => 'Fiat',
                'model'            => 'Mobi',
                'year'             => 2024,
                'plate'            => 'ABC-1D23',
                'color'            => 'Branco',
                'daily_price'      => 89.90,
                'doors'            => 4,
                'seats'            => 5,
                'transmission'     => 'manual',
                'air_conditioning' => true,
                'fuel_type'        => 'flex',
                'is_available'     => true,
            ],
            [
                'category_id'      => $economico,
                'brand'            => 'Renault',
                'model'            => 'Kwid',
                'year'             => 2024,
                'plate'            => 'DEF-4G56',
                'color'            => 'Vermelho',
                'daily_price'      => 94.90,
                'doors'            => 4,
                'seats'            => 5,
                'transmission'     => 'manual',
                'air_conditioning' => true,
                'fuel_type'        => 'flex',
                'is_available'     => true,
            ],

            // === COMPACTOS ===
            [
                'category_id'      => $compacto,
                'brand'            => 'Volkswagen',
                'model'            => 'Polo',
                'year'             => 2024,
                'plate'            => 'GHI-7J89',
                'color'            => 'Prata',
                'daily_price'      => 129.90,
                'doors'            => 4,
                'seats'            => 5,
                'transmission'     => 'automatic',
                'air_conditioning' => true,
                'fuel_type'        => 'flex',
                'is_available'     => true,
            ],
            [
                'category_id'      => $compacto,
                'brand'            => 'Hyundai',
                'model'            => 'HB20',
                'year'             => 2024,
                'plate'            => 'JKL-0M12',
                'color'            => 'Azul',
                'daily_price'      => 124.90,
                'doors'            => 4,
                'seats'            => 5,
                'transmission'     => 'automatic',
                'air_conditioning' => true,
                'fuel_type'        => 'flex',
                'is_available'     => true,
            ],

            // === SEDANS ===
            [
                'category_id'      => $sedan,
                'brand'            => 'Toyota',
                'model'            => 'Corolla',
                'year'             => 2024,
                'plate'            => 'MNO-3P45',
                'color'            => 'Preto',
                'daily_price'      => 189.90,
                'doors'            => 4,
                'seats'            => 5,
                'transmission'     => 'automatic',
                'air_conditioning' => true,
                'fuel_type'        => 'flex',
                'is_available'     => true,
            ],
            [
                'category_id'      => $sedan,
                'brand'            => 'Honda',
                'model'            => 'Civic',
                'year'             => 2024,
                'plate'            => 'PQR-6S78',
                'color'            => 'Cinza',
                'daily_price'      => 199.90,
                'doors'            => 4,
                'seats'            => 5,
                'transmission'     => 'automatic',
                'air_conditioning' => true,
                'fuel_type'        => 'flex',
                'is_available'     => true,
            ],

            // === SUVs ===
            [
                'category_id'      => $suv,
                'brand'            => 'Jeep',
                'model'            => 'Compass',
                'year'             => 2024,
                'plate'            => 'STU-9V01',
                'color'            => 'Cinza Grafite',
                'daily_price'      => 249.90,
                'doors'            => 4,
                'seats'            => 5,
                'transmission'     => 'automatic',
                'air_conditioning' => true,
                'fuel_type'        => 'flex',
                'is_available'     => true,
            ],
            [
                'category_id'      => $suv,
                'brand'            => 'Hyundai',
                'model'            => 'Creta',
                'year'             => 2024,
                'plate'            => 'VWX-2Y34',
                'color'            => 'Branco',
                'daily_price'      => 219.90,
                'doors'            => 4,
                'seats'            => 5,
                'transmission'     => 'automatic',
                'air_conditioning' => true,
                'fuel_type'        => 'flex',
                'is_available'     => true,
            ],
            [
                'category_id'      => $suv,
                'brand'            => 'Chevrolet',
                'model'            => 'Tracker',
                'year'             => 2024,
                'plate'            => 'YZA-5B67',
                'color'            => 'Vermelho',
                'daily_price'      => 209.90,
                'doors'            => 4,
                'seats'            => 5,
                'transmission'     => 'automatic',
                'air_conditioning' => true,
                'fuel_type'        => 'flex',
                'is_available'     => true,
            ],

            // === PICKUPS ===
            [
                'category_id'      => $pickup,
                'brand'            => 'Fiat',
                'model'            => 'Toro',
                'year'             => 2024,
                'plate'            => 'BCD-8E90',
                'color'            => 'Marrom',
                'daily_price'      => 269.90,
                'doors'            => 4,
                'seats'            => 5,
                'transmission'     => 'automatic',
                'air_conditioning' => true,
                'fuel_type'        => 'diesel',
                'is_available'     => true,
            ],
            [
                'category_id'      => $pickup,
                'brand'            => 'Toyota',
                'model'            => 'Hilux',
                'year'             => 2024,
                'plate'            => 'EFG-1H23',
                'color'            => 'Prata',
                'daily_price'      => 329.90,
                'doors'            => 4,
                'seats'            => 5,
                'transmission'     => 'automatic',
                'air_conditioning' => true,
                'fuel_type'        => 'diesel',
                'is_available'     => true,
            ],

            // === LUXO ===
            [
                'category_id'      => $luxo,
                'brand'            => 'BMW',
                'model'            => 'Série 3 320i',
                'year'             => 2024,
                'plate'            => 'HIJ-4K56',
                'color'            => 'Preto',
                'daily_price'      => 449.90,
                'doors'            => 4,
                'seats'            => 5,
                'transmission'     => 'automatic',
                'air_conditioning' => true,
                'fuel_type'        => 'gasoline',
                'is_available'     => true,
            ],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::create($vehicle);
        }
    }
}
