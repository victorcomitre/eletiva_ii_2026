<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * MODEL: Reservation
 *
 * Representa uma reserva de veículo, conecta um usuário (cliente) a um veículo em um período específico.
 *
 * Relacionamentos:
 * - Uma reserva PERTENCE A um usuário (N:1)
 * - Uma reserva PERTENCE A um veículo (N:1)
 */
class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'vehicle_id',
        'pickup_date',
        'return_date',
        'total_days',
        'total_price',
        'status',
        'notes',
    ];


    protected $casts = [
        'pickup_date' => 'date',
        'return_date' => 'date',
        'total_price' => 'decimal:2',
        'total_days' => 'integer',
    ];


    // RELACIONAMENTOS

    // Uma reserva PERTENCE A um usuário.

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Uma reserva PERTENCE A um veículo.

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }


    /**
     * Retorna o preço total formatado.
     */
    public function getFormattedTotalAttribute(): string
    {
        return 'R$ ' . number_format($this->total_price, 2, ',', '.');
    }

    /**
     * Retorna a cor CSS do badge de status.
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'confirmed' => 'bg-blue-100 text-blue-800',
            'active' => 'bg-green-100 text-green-800',
            'completed' => 'bg-gray-100 text-gray-800',
            'cancelled' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Retorna o label em português do status.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Pendente',
            'confirmed' => 'Confirmada',
            'active' => 'Em andamento',
            'completed' => 'Concluída',
            'cancelled' => 'Cancelada',
            default => $this->status,
        };
    }

    /**
     * Verifica se a reserva pode ser cancelada pelo cliente.
     */
    public function canBeCancelledByClient(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Calcula os valores automaticamente
     */
    public function calculateTotals(float $dailyPrice): void
    {
        $pickup = Carbon::parse($this->pickup_date);
        $return = Carbon::parse($this->return_date);

        $this->total_days = max(1, $pickup->diffInDays($return));
        $this->total_price = $this->total_days * $dailyPrice;
    }
}
