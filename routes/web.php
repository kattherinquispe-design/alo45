<?php

use App\Http\Controllers\ConductorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupervisionController;
use App\Http\Controllers\UnidadController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/unidades', [UnidadController::class, 'index'])->name('unidades.index');
    Route::get('/conductores', [ConductorController::class, 'index'])->name('conductores.index');
    Route::post('/conductores', [ConductorController::class, 'store'])->name('conductores.store');
    Route::delete('/conductores/{conductor}', [ConductorController::class, 'destroy'])->name('conductores.destroy');

    // Supervisión / Faltas
    Route::get('/supervision', [SupervisionController::class, 'index'])->name('supervision.index');
    Route::post('/supervision/faltas', [SupervisionController::class, 'store'])->name('supervision.faltas.store');
    Route::delete('/supervision/faltas/{falta}', [SupervisionController::class, 'destroyFalta'])->name('supervision.faltas.destroy');

    Route::get('/importar', [ImportController::class, 'index'])->name('importar.index');
    Route::post('/importar/preview', [ImportController::class, 'preview'])->name('importar.preview');
    Route::post('/importar', [ImportController::class, 'store'])->name('importar.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
