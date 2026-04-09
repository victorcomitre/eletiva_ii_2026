<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * MODEL: VehicleReview
 *
 * Representa a avaliação de um cliente sobre um veículo que ele alugou.
 *
 * Relacionamentos:
 * - Uma avaliação PERTENCE A um usuário (N:1)
 * - Uma avaliação PERTENCE A um veículo (N:1)
 *
 */
class VehicleReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'vehicle_id',
        'rating',
        'comment',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    // RELACIONAMENTOS
    //Avaliação PERTENCE A um usuário.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Avaliação PERTENCE A um veículo.
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }
}
