<?php

use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// 1. Landing page (bebas diakses)
Route::get('/', function () {
    return view('welcome');
});

// 2. Auth routes (guest only)
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
});

// 3. Logout (harus login)
Route::post('logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// 4. Dashboard
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'admin') {
        $aspirasi = App\Models\Aspirasi::count();
        return view('dashboard.admin', compact('aspirasi'));
    }

    $aspirasi = $user->aspirasi()->count();
    return view('dashboard.siswa', compact('aspirasi'));
})->middleware('auth')->name('dashboard');

// 5. Aspirasi (harus login)
Route::middleware('auth')->group(function () {
    Route::get('aspirasi', [AspirasiController::class, 'index'])->name('aspirasi.index');
    Route::get('aspirasi/create', [AspirasiController::class, 'create'])->name('aspirasi.create');
    Route::post('aspirasi', [AspirasiController::class, 'store'])->name('aspirasi.store');
    Route::get('aspirasi/{aspirasi}', [AspirasiController::class, 'show'])->name('aspirasi.show');
    Route::get('aspirasi/{aspirasi}/edit', [AspirasiController::class, 'edit'])->name('aspirasi.edit');
    Route::put('aspirasi/{aspirasi}', [AspirasiController::class, 'update'])->name('aspirasi.update');
    Route::delete('aspirasi/{aspirasi}', [AspirasiController::class, 'destroy'])->name('aspirasi.destroy');
    Route::post('aspirasi/{aspirasi}/status', [AspirasiController::class, 'updateStatus'])->name('aspirasi.updateStatus');

    // Kategori
    Route::resource('kategori', KategoriController::class)->except(['show']);
});