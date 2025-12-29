<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Barista\BaristaOrderController;
use App\Http\Controllers\Client\MenuController;
use App\Http\Controllers\Client\ClientOrderController;

// Página de inicio
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Rutas de autenticación
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Rutas del Cliente
Route::middleware(['auth'])->group(function () {
    Route::get('/menu', [MenuController::class, 'index'])->name('menu');
    Route::get('/products/{product}', [MenuController::class, 'show'])->name('products.show');

    Route::prefix('my-orders')->name('client.orders.')->group(function () {
        Route::get('/', [ClientOrderController::class, 'index'])->name('index');
        Route::post('/', [ClientOrderController::class, 'store'])->name('store');
        Route::get('/{order}', [ClientOrderController::class, 'show'])->name('show');
    });
});

// Rutas del Barista
Route::middleware(['auth'])->prefix('barista')->name('barista.')->group(function () {
    Route::get('/orders', [BaristaOrderController::class, 'index'])->name('orders');
    Route::patch('/orders/{order}/status', [BaristaOrderController::class, 'updateStatus'])->name('orders.update-status');
});

// Rutas del Admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('orders', AdminOrderController::class)->only(['index', 'show']);
});
