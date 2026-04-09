<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * MODEL: Vehicle
 *
 * Representa um veículo da frota da locadora.
 *
 * Relacionamentos:
 * - Um veículo PERTENCE A uma categoria (N:1)
 * - Um veículo TEM MUITAS reservas (1:N)
 * - Um veículo TEM MUITAS avaliações (1:N)
 */
class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'brand',
        'model',
        'year',
        'plate',
        'color',
        'daily_price',
        'image',
        'doors',
        'seats',
        'transmission',
        'air_conditioning',
        'fuel_type',
        'is_available',
    ];

    /**
     * $casts converte automaticamente os tipos.
     */
    protected $casts = [
        'daily_price' => 'decimal:2',
        'air_conditioning' => 'boolean',
        'is_available' => 'boolean',
        'year' => 'integer',
        'doors' => 'integer',
        'seats' => 'integer',
    ];


    // RELACIONAMENTOS

    // Um veículo PERTENCE A uma categoria.

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Um veículo TEM MUITAS reservas.
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    //Um veículo TEM MUITAS avaliações.

    public function reviews(): HasMany
    {
        return $this->hasMany(VehicleReview::class);
    }


    // Retorna marca + modelo).

    public function getFullNameAttribute(): string
    {
        return "{$this->brand} {$this->model}";
    }

    // Retorna o preço formatado em reais.

    public function getFormattedPriceAttribute(): string
    {
        return 'R$ ' . number_format($this->daily_price, 2, ',', '.');
    }

    // Retorna a média de avaliações do veículo.
    public function getAverageRatingAttribute(): float
    {
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }


    public function isAvailableForPeriod(string $pickupDate, string $returnDate, ?int $excludeReservationId = null): bool
    {
        $query = $this->reservations()
            ->whereIn('status', ['pending', 'confirmed', 'active'])
            ->where('pickup_date', '<', $returnDate)
            ->where('return_date', '>', $pickupDate);

        // Exclui uma reserva específica
        if ($excludeReservationId) {
            $query->where('id', '!=', $excludeReservationId);
        }

        // Se NÃO existir nenhuma reserva conflitante, o veículo está disponível
        return !$query->exists();
    }
}
