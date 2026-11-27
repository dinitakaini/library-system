<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoanController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Buku
    Route::resource('books', BookController::class);

    // Kategori
    Route::get('/categories', [CategoryController::class, 'index']);

    // Anggota
    Route::resource('members', MemberController::class)
        ->only(['index', 'create', 'store']);

    // Peminjaman
    Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
    Route::get('/loans/create', [LoanController::class, 'create'])->name('loans.create');
    Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');

    // Pengembalian
    Route::patch('/loans/{id}/return', [LoanController::class, 'returnBook'])
        ->name('loans.return');

    // Pengguna khusus admin
    Route::middleware('can:manage-users')->group(function () {
        Route::resource('users', UserController::class);
    });
});
