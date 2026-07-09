<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\PublicMenuController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Guest check for root path
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Dashboard / Admin Panel
Route::middleware('auth')->group(function () {
    // Cafe settings dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard', [DashboardController::class, 'updateCafe'])->name('dashboard.update');
    Route::get('/dashboard/orders/check', [DashboardController::class, 'checkNewOrders'])->name('dashboard.orders.check');
    Route::post('/dashboard/orders/{order}/complete', [DashboardController::class, 'completeOrder'])->name('dashboard.orders.complete');

    // Menu Item CRUD
    Route::resource('menu', MenuController::class)->except(['show']);
    Route::post('menu/{menu}/toggle', [MenuController::class, 'toggleAvailability'])->name('menu.toggle');

    // Tables Management
    Route::get('/tables', [TableController::class, 'index'])->name('tables.index');
    Route::post('/tables', [TableController::class, 'store'])->name('tables.store');
    Route::delete('/tables/{table}', [TableController::class, 'destroy'])->name('tables.destroy');
});

// Public Customer Menu View (Accessible online without login via QR code scanning)
Route::get('/menu/{identifier}', [PublicMenuController::class, 'showMenu'])->name('public.menu');
Route::post('/menu/{identifier}/order', [PublicMenuController::class, 'storeOrder'])->name('public.menu.order');
