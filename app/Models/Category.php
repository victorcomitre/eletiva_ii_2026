<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * MODEL: Category
 *
 * Representa uma categoria de veículos
 *
 * Relacionamento principal:
 * - Uma categoria TEM MUITOS veículos (1:N)
 */
class Category extends Model
{
    use HasFactory;

    /**
     * Campos que podem ser preenchidos via create() ou update().
     */
    protected $fillable = [
        'name',
        'description',
    ];

    // RELACIONAMENTOS

    // Uma categoria TEM MUITOS veículos.

    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class);
    }
}
