
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::redirect('/', '/login');

// Route untuk pengguna yang belum login
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

});

// Route untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Manajemen tugas
    Route::resource('tasks', TaskController::class);

    // Kalender
    Route::get('/kalender', [TaskController::class, 'calendar'])
        ->name('calendar');

    // Pengaturan
    Route::prefix('pengaturan')->name('settings.')->group(function () {

        // Halaman utama pengaturan
        Route::get('/', [SettingController::class, 'index'])
            ->name('index');

        // Profil
        Route::put('/profil', [SettingController::class, 'updateProfile'])
            ->name('profile');

        // Avatar
        Route::post('/avatar', [SettingController::class, 'updateAvatar'])
            ->name('avatar');

        Route::delete('/avatar', [SettingController::class, 'removeAvatar'])
            ->name('avatar.remove');

        // Password
        Route::put('/password', [SettingController::class, 'updatePassword'])
            ->name('password');

        // Tampilan
        Route::put('/tampilan', [SettingController::class, 'updateAppearance'])
            ->name('appearance');

        // Preferensi
        Route::put('/preferensi', [SettingController::class, 'updatePreferences'])
            ->name('preferences');

        // Pengingat
        Route::put('/pengingat', [SettingController::class, 'updateReminder'])
            ->name('reminder');

        // Hapus tugas selesai
        Route::delete('/tugas-selesai', [SettingController::class, 'destroyCompleted'])
            ->name('completed.destroy');

        // Hapus akun
        Route::delete('/akun', [SettingController::class, 'destroyAccount'])
            ->name('account.destroy');

    });

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
