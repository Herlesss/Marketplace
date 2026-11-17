<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArtesanoController;
use App\Http\Controllers\CompradorController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'role:artesano'])->prefix('artesano')->name('artesano.')->group(function () {
    Route::get('/dashboard', [ArtesanoController::class, 'dashboard'])->name('dashboard');
    Route::post('/tienda', [ArtesanoController::class, 'guardarTienda'])->name('tienda.guardar');
    Route::get('/productos', [ArtesanoController::class, 'productos'])->name('productos');
    Route::get('/productos/crear', [ArtesanoController::class, 'crearProducto'])->name('productos.crear');
    Route::post('/productos/crear', [ArtesanoController::class, 'guardarProducto'])->name('productos.guardar');
    Route::post('/pedidos/{id}/estado', [ArtesanoController::class, 'actualizarEstadoPedido'])->name('pedidos.estado');
});

Route::middleware(['auth', 'role:comprador'])->prefix('comprador')->name('comprador.')->group(function () {
    Route::get('/dashboard', [CompradorController::class, 'dashboard'])->name('dashboard');
    Route::get('/catalogo', [CompradorController::class, 'catalogo'])->name('catalogo');
    Route::post('/pedidos', [CompradorController::class, 'registrarPedido'])->name('pedidos.registrar');
});
