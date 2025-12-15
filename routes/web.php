<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\InformeController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\GastoController;
use App\Http\Controllers\ProfileController;  // 👈 FALTABA ESTO

// =====================
// 🔥 INICIO (Pantalla inicial)
// =====================
Route::get('/', function () {
    return view('inicio');
})->name('inicio');

// =====================
// 📌 DASHBOARD
// =====================
Route::get('/dashboard', function () {
    return redirect()->route('menu');
})->middleware(['auth'])->name('dashboard');

// =====================
// 🔐 AUTENTICACIÓN BREEZE
// =====================
require __DIR__.'/auth.php';

// =====================
// 🔓 RUTAS PARA USUARIOS LOGUEADOS
// =====================
Route::middleware('auth')->group(function () {

    // =============================
    // 📦 INVENTARIO
    // =============================
    Route::get('/inventario', [InventarioController::class, 'index'])->name('menu');

    // CRUD PRODUCTOS
    Route::get('/agregar', fn() => view('agregar'))->name('agregar');
    Route::post('/agregar', [ProductoController::class, 'guardar'])->name('guardar.producto');
    Route::get('/producto/{id}/editar', [ProductoController::class, 'editar'])->name('producto.editar');
    Route::post('/producto/{id}/actualizar', [ProductoController::class, 'actualizar'])->name('producto.actualizar');
    Route::delete('/producto/{id}/borrar', [ProductoController::class, 'destroy'])->name('producto.borrar');

    // =============================
    // 📊 INFORME
    // =============================
    Route::get('/informe', [InformeController::class, 'index'])->name('informe');
    Route::get('/informe/pdf', [InformeController::class, 'generarPDF'])->name('informe.pdf');
    Route::get('/cuestionario', [InformeController::class, 'cuestionario'])->name('cuestionario');

    // =============================
    // 💸 GASTOS
    // =============================
    Route::get('/gastos', [GastoController::class, 'index'])->name('gastos');
    Route::post('/gastos', [GastoController::class, 'store'])->name('gastos.store');
    Route::get('/gastos/{id}/editar', [GastoController::class, 'edit'])->name('gastos.editar');
    Route::post('/gastos/{id}/actualizar', [GastoController::class, 'update'])->name('gastos.actualizar');
    Route::delete('/gastos/{id}/eliminar', [GastoController::class, 'destroy'])->name('gastos.eliminar');

    // =============================
    // 📦 LOTES
    // =============================
    Route::get('/lotes', [LoteController::class, 'index'])->name('lotes.index');
    Route::get('/lotes/crear', [LoteController::class, 'create'])->name('lotes.crear');
    Route::post('/lotes', [LoteController::class, 'store'])->name('lotes.store');
    Route::get('/lotes', [LoteController::class, 'index'])->name('lotes.index');

    // =============================
    // 👤 PERFIL USUARIO (BREEZE)
    // =============================
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
