<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\Guest\GuestController;
use App\Http\Controllers\Guest\AuthController;
use App\Http\Controllers\Guest\PasswordResetController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\PasienHewanController;
use App\Http\Controllers\Admin\LayananKlinikController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\JadwalPraktikController;
use App\Http\Controllers\Admin\TestimoniController;
use App\Http\Controllers\Admin\UserController;

//Guest (Home, Login, Register)
Route::get('/', [GuestController::class, 'index'])->name('home');
Route::get('/guest', [GuestController::class, 'index']);

Route::get('/auth', [AuthController::class, 'showLogin'])->name('login');
Route::post('/auth', [AuthController::class, 'login'])->name('login.process');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

// Login With Google
Route::get('/auth/redirect-google', [AuthController::class, 'redirectToGoogle'])->name('redirect.google');
Route::get('/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');

// Forgot password (kirim link reset lewat email, maksimal 3x per menit)
Route::get('/forgot-password', [PasswordResetController::class, 'create'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'store'])
    ->middleware('throttle:3,1')
    ->name('password.email');

// Reset password (link dikirim lewat email saat registrasi / lupa password)
Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('checkislogin')
    ->name('logout');

//Admin (wajib login -> middleware checkislogin, lalu dibatasi per role -> checkrole)
Route::middleware(['checkislogin'])->group(function () {

    // Dashboard: semua user yang sudah login
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

    Route::prefix('admin')->group(function () {

        // Hanya Admin: kelola data user, dokter, dan jadwal praktik
        Route::middleware(['checkrole:Admin'])->group(function () {
            Route::resource('user', UserController::class);
            Route::resource('dokter', DokterController::class);
            Route::resource('jadwal-praktik', JadwalPraktikController::class);
        });

        // Admin dan Pemilik Hewan: data klinik
        Route::middleware(['checkrole:Admin,Pemilik Hewan'])->group(function () {
            Route::resource('pasien-hewan', PasienHewanController::class);
            Route::resource('layanan-klinik', LayananKlinikController::class);
            Route::resource('testimoni', TestimoniController::class);
        });
    });
});

Route::post('question/store', [QuestionController::class, 'store'])
    ->name('question.store');

Route::get('/home', function () {
    return view('home');
});
