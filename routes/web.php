<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\VacacionController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;

// Rutas Públicas
Route::get('/', [VacacionController::class, 'index'])->name('vacaciones.index');
Route::get('/vacacion/{id}', [VacacionController::class, 'show'])->name('vacaciones.show');

// Rutas de Autenticación
Auth::routes(['verify' => true]);
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Rutas Protegidas (Usuario Autenticado y Verificado)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/perfil', [UserController::class, 'perfil'])->name('user.perfil');

    Route::post('/reserva/store', [ReservaController::class, 'store'])->name('reserva.store');
    Route::delete('/reserva/destroy', [ReservaController::class, 'destroy'])->name('reserva.destroy');

    Route::post('/comentario/store', [ComentarioController::class, 'store'])->name('comentario.store');
    Route::get('/comentario/edit/{id}', [ComentarioController::class, 'edit'])->name('comentario.edit');
    Route::put('/comentario/update/{id}', [ComentarioController::class, 'update'])->name('comentario.update');
    Route::delete('/comentario/destroy/{id}', [ComentarioController::class, 'destroy'])->name('comentario.destroy');
});

// Rutas de Administración (admin, advanced)
Route::middleware(['auth', 'rol:admin,advanced'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');

    Route::get('/admin/create', [AdminController::class, 'create'])->name('admin.create');
    Route::post('/admin/store', [AdminController::class, 'store'])->name('admin.store');
    
    Route::get('/admin/edit/{id}', [AdminController::class, 'edit'])->name('admin.edit');
    Route::put('/admin/update/{id}', [AdminController::class, 'update'])->name('admin.update');
    Route::delete('/admin/destroy/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');
});