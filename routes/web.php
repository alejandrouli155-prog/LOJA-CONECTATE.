<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReporteController as AdminReporteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReporteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/acerca-de', [HomeController::class, 'acerca'])->name('acerca');

Route::middleware('guest')->group(function (): void {
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('registro');
    Route::post('/registro', [AuthController::class, 'register'])->name('registro.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
Route::get('/reportes/crear', [ReporteController::class, 'create'])
    ->middleware('auth')
    ->name('reportes.create');
Route::post('/reportes', [ReporteController::class, 'store'])
    ->middleware('auth')
    ->name('reportes.store');
Route::get('/mis-reportes', [ReporteController::class, 'mios'])
    ->middleware('auth')
    ->name('mis-reportes');
Route::get('/reportes/{reporte}/foto', [ReporteController::class, 'foto'])->name('reportes.foto');
Route::get('/reportes/{reporte}', [ReporteController::class, 'show'])->name('reportes.show');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function (): void {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/reportes', [AdminReporteController::class, 'index'])->name('reportes.index');
        Route::get('/reportes/{reporte}', [AdminReporteController::class, 'show'])->name('reportes.show');
        Route::patch('/reportes/{reporte}/estado', [AdminReporteController::class, 'updateEstado'])->name('reportes.estado');
        Route::delete('/reportes/{reporte}', [AdminReporteController::class, 'destroy'])->name('reportes.destroy');
    });
