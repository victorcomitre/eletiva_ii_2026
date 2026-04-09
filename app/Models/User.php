<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * MODEL: User
 *
 * Representa tanto clientes quanto administradores do sistema. Campo 'role' (client ou admin).
 *
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // $fillable define quais campos podem ser preenchidos via mass assignment.
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'cpf',
    ];

    // $hidden define campos que não aparecem quando o model é convertido
    protected $hidden = [
        'password',
        'remember_token',
    ];

    //$casts faz converter automaticamente o tipo do campo. 'password' => 'hashed' faz o hash automático ao setar o valor.
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    // RELACIONAMENTOS
    // Um usuário TEM MUITAS reservas.
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    // Um usuário TEM MUITAS avaliações de veículos.

    public function reviews(): HasMany
    {
        return $this->hasMany(VehicleReview::class);
    }


    // Verifica se o usuário é admin.

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Verifica se o usuário é cliente.
    public function isClient(): bool
    {
        return $this->role === 'client';
    }
}
