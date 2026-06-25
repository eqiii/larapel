<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LcdController;
use App\Http\Controllers\ServoController;
use Illuminate\Support\Facades\Route;

// ===== AUTH ROUTES =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ===== REDIRECT ROOT =====
Route::get('/', fn() => redirect('/dashboard'));

// ===== DASHBOARD ROUTES (AUTH REQUIRED) =====
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/sensors', [DashboardController::class, 'sensors'])->name('dashboard.sensors');
    Route::get('/dashboard/devices', [DashboardController::class, 'devices'])->name('dashboard.devices');
    Route::get('/dashboard/mqtt', [DashboardController::class, 'mqtt'])->name('dashboard.mqtt');
    Route::get('/dashboard/logs', [DashboardController::class, 'logs'])->name('dashboard.logs');

    // Servo
    Route::get('/dashboard/servo', [ServoController::class, 'index'])->name('dashboard.servo');
    Route::post('/dashboard/servo/control', [ServoController::class, 'control'])->name('servo.control');

    // LCD
    Route::get('/dashboard/lcd', [LcdController::class, 'index'])->name('dashboard.lcd');
    Route::post('/dashboard/lcd/send', [LcdController::class, 'send'])->name('lcd.send');
});
