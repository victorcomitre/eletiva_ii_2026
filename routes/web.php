<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ClientReservationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\VehicleController as AdminVehicleController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;

// Vitrine Pública
Route::get('/', [VehicleController::class, 'index'])->name('vehicles.index');
Route::get('/veiculos/{vehicle}', [VehicleController::class, 'show'])->name('vehicles.show');

// Autenticação
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Área do Cliente autenticado
Route::middleware('auth')->prefix('cliente')->group(function () {
    Route::get('/reservas', [ClientReservationController::class, 'index'])->name('client.reservations');
    Route::get('/reservar/{vehicle}', [ClientReservationController::class, 'create'])->name('client.reservations.create');
    Route::post('/reservar', [ClientReservationController::class, 'store'])->name('client.reservations.store');
    Route::patch('/reservas/{reservation}/cancelar', [ClientReservationController::class, 'cancel'])->name('client.reservations.cancel');
});

// Painel Administrativo
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('vehicles', AdminVehicleController::class)->except('show');

    Route::get('/reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/{reservation}', [AdminReservationController::class, 'show'])->name('reservations.show');
    Route::patch('/reservations/{reservation}/status', [AdminReservationController::class, 'updateStatus'])->name('reservations.updateStatus');
});
