<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TaskController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::redirect('/', '/login');

// Route untuk pengguna yang belum login
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

});

// Route untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen tugas
    Route::resource('tasks', TaskController::class);

    // Kalender
    Route::get('/kalender', [TaskController::class, 'calendar'])->name('calendar');

    // Pengaturan
    Route::prefix('pengaturan')->name('settings.')->group(function () {

        Route::get('/', [SettingController::class, 'index'])->name('index');

        // Profil dan avatar
        Route::put('/profil', [SettingController::class, 'updateProfile'])->name('profile');
        Route::post('/avatar', [SettingController::class, 'updateAvatar'])->name('avatar');
        Route::delete('/avatar', [SettingController::class, 'removeAvatar'])->name('avatar.remove');

        // Password, tampilan, preferensi, pengingat
        Route::put('/password', [SettingController::class, 'updatePassword'])->name('password');
        Route::put('/tampilan', [SettingController::class, 'updateAppearance'])->name('appearance');
        Route::put('/preferensi', [SettingController::class, 'updatePreferences'])->name('preferences');
        Route::put('/pengingat', [SettingController::class, 'updateReminder'])->name('reminder');

        // Hapus tugas selesai dan hapus akun
        Route::delete('/tugas-selesai', [SettingController::class, 'destroyCompleted'])->name('completed.destroy');
        Route::delete('/akun', [SettingController::class, 'destroyAccount'])->name('account.destroy');

    });

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

});

// Route khusus admin
Route::middleware(['auth', AdminOnly::class])->group(function () {

    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::delete('/admin/users/{user}', [AdminController::class, 'destroy'])->name('admin.users.destroy');

});
