<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RestaurantController;
use Illuminate\Support\Facades\Route;

Route::get('/transaksi', function () {
    return view('transaksi.transaksi', ['activeTab' => 'semua']);
});

Route::get('/transaksi/belum-dibayar', function () {
    return view('transaksi.transaksi', ['activeTab' => 'belum']);
});

Route::get('/transaksi/aktif', function () {
    return view('transaksi.transaksi', ['activeTab' => 'aktif']);
});

Route::get('/transaksi/riwayat', function () {
    return view('transaksi.transaksi', ['activeTab' => 'riwayat']);
});



/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

// Dashboard publik (Homepage)
Route::get('/', [RestaurantController::class, 'dashboard'])->name('home');

// Detail Restoran
Route::get('/restaurant/{id}', [RestaurantController::class, 'show'])->name('restaurant.show');

// Halaman Static
Route::view('/about', 'about')->name('about');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (Tamu / Guest)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'proseslogin'])->name('login.post');

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

});

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (Sudah Login / Auth)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Dashboard Private
    Route::get('/app/dashboard', [RestaurantController::class, 'dashboard'])->name('dashboard.private');

    // Profile user
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
