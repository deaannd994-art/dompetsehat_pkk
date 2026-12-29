<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DailyTipController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OjkEntityController;
use App\Http\Controllers\Admin\PkkGroupController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DesignSystemController;
use App\Http\Controllers\FinancialCheckController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoanSimulationController;
use App\Http\Controllers\OjkCheckController;
use App\Http\Controllers\SavingsController;
use App\Http\Controllers\ShowcaseController;
use Illuminate\Support\Facades\Route;

// Auth & Guest Mode
Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
Route::post('/masuk', [AuthController::class, 'login'])
    ->middleware('throttle:login')
    ->name('login.store');

Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');

Route::post('/mode-tamu', [AuthController::class, 'enterGuest'])->name('guest.enter');
Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

// Core Screens (work seamlessly for both logged-in members & Guest Mode)
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/cek-keuangan', [FinancialCheckController::class, 'index'])->name('health.index');
Route::post('/cek-keuangan', [FinancialCheckController::class, 'store'])->name('health.store');

Route::get('/simulasi-pinjol', [LoanSimulationController::class, 'index'])->name('simulation.index');
Route::post('/simulasi-pinjol', [LoanSimulationController::class, 'store'])->name('simulation.store');

Route::get('/api/ojk-check', [OjkCheckController::class, 'check'])
    ->middleware('throttle:30,1')
    ->name('ojk.check');

Route::get('/nabung-pkk', [SavingsController::class, 'index'])->name('savings.index');
Route::post('/nabung-pkk/setoran', [SavingsController::class, 'deposit'])->name('savings.deposit');
Route::patch('/nabung-pkk/minggu/{week}', [SavingsController::class, 'toggleWeek'])
    ->whereNumber('week')
    ->name('savings.week.toggle');
Route::post('/nabung-pkk/bagikan-wa', [SavingsController::class, 'shareWa'])->name('savings.share-wa');

// Design System & 7-Frame Showcase
Route::get('/design-system', [DesignSystemController::class, 'index'])->name('design-system');
Route::get('/showcase', [ShowcaseController::class, 'index'])->name('showcase');

// Admin Panel (Pengurus PKK — aggregate anonymous metrics + CRUD)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/kelompok', [PkkGroupController::class, 'index'])->name('groups.index');
    Route::post('/kelompok', [PkkGroupController::class, 'store'])->name('groups.store');
    Route::put('/kelompok/{group}', [PkkGroupController::class, 'update'])->name('groups.update');
    Route::delete('/kelompok/{group}', [PkkGroupController::class, 'destroy'])->name('groups.destroy');

    Route::get('/tips', [DailyTipController::class, 'index'])->name('tips.index');
    Route::post('/tips', [DailyTipController::class, 'store'])->name('tips.store');
    Route::put('/tips/{tip}', [DailyTipController::class, 'update'])->name('tips.update');
    Route::delete('/tips/{tip}', [DailyTipController::class, 'destroy'])->name('tips.destroy');

    Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::post('/pengumuman', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::put('/pengumuman/{announcement}', [AnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('/pengumuman/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

    Route::get('/ojk', [OjkEntityController::class, 'index'])->name('ojk.index');
    Route::post('/ojk', [OjkEntityController::class, 'store'])->name('ojk.store');
    Route::put('/ojk/{entity}', [OjkEntityController::class, 'update'])->name('ojk.update');
    Route::delete('/ojk/{entity}', [OjkEntityController::class, 'destroy'])->name('ojk.destroy');
});
