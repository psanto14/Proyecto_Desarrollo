<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;

// Página de inicio (catálogo público)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Página de contacto pública
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Autenticación generada por Breeze
require __DIR__.'/auth.php';

// TODAS las rutas protegidas (requieren login)
Route::middleware(['auth'])->group(function () {

    // Panel del usuario
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Perfil del usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('password.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Formulario de contacto autenticado
    Route::post('/contact', function () {
        return redirect('/contact')->with('success', '✓ Mensaje enviado correctamente.');
    })->name('contact.store');

    // CRUD de productos
    Route::resource('products', ProductController::class)->except(['show']);
});

// Ver detalles de producto (público) - SIEMPRE AL FINAL
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
