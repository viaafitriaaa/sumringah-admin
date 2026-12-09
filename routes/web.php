<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Owner\MenuController;
use App\Http\Controllers\Owner\MejaController;
use App\Http\Controllers\Owner\SettingController;
use App\Http\Controllers\Pegawai\MejaController as PegawaiMejaController;
use App\Http\Controllers\Pegawai\MenuController as PegawaiMenuController;
use App\Http\Controllers\TableQrController;

Route::redirect('/', '/pelanggan');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:admin-login')->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Redirect dashboard sesuai role
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'owner') {
        return redirect()->route('owner.dashboard');
    }

    return redirect()->route('pegawai.dashboard');
})->middleware('auth');

// Fitur Owner
Route::middleware(['auth', 'owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

        // Menu & Stok
        Route::resource('menus', MenuController::class)->except('show');

        // Owner hanya dapat melihat dan memantau meja
        Route::get('/mejas', [MejaController::class, 'index'])
            ->name('mejas.index');

        // Pengaturan Owner
        Route::get('/settings', [SettingController::class, 'index'])
            ->name('settings.index');

        Route::post('/settings/profile', [SettingController::class, 'updateProfile'])
            ->name('settings.profile');

        Route::post('/settings/hours', [SettingController::class, 'updateHours'])
            ->name('settings.hours');

        Route::post('/settings/password', [SettingController::class, 'updatePassword'])
            ->name('settings.password');
    });

// Fitur Pegawai
Route::middleware(['auth', 'pegawai'])
    ->prefix('pegawai')
    ->name('pegawai.')
    ->group(function () {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

        // Info Meja
        Route::resource('mejas', PegawaiMejaController::class)->except('show');

        // Menu & Stok
        Route::get('/menus', [PegawaiMenuController::class, 'index'])
            ->name('menus.index');

        Route::patch('/menus/{menu}/stok', [PegawaiMenuController::class, 'updateStok'])
            ->name('menus.updateStok');
    });

Route::middleware(['auth', 'can:manage-table-qr'])->prefix('admin/meja')->name('admin.tables.')->group(function () {
    Route::get('/', [TableQrController::class, 'index'])->name('index');
    Route::get('/timer', [TableQrController::class, 'timers'])->name('timers');
    Route::patch('/timer/{order}', [TableQrController::class, 'closeTimer'])->name('timers.close');
    Route::post('/{meja}/qr', [TableQrController::class, 'store'])->name('store');
    Route::get('/{meja}/qr', [TableQrController::class, 'show'])->name('show');
    Route::get('/{meja}/qr.svg', [TableQrController::class, 'image'])->name('image');
    Route::patch('/{meja}/qr', [TableQrController::class, 'update'])->name('update');
    Route::delete('/{meja}/qr', [TableQrController::class, 'destroy'])->name('destroy');
});

require __DIR__.'/customer.php';
