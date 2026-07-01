<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\TempatMakanController;
use App\Http\Controllers\Admin\MenuMakananController;
use App\Http\Controllers\Admin\KriteriaController;
use App\Http\Controllers\Admin\ImportController;
use App\Http\Controllers\Admin\PengujianController;
// TAMBAHAN 1: Import Controller Rekomendasi untuk Mahasiswa
use App\Http\Controllers\User\RekomendasiController; 
use App\Models\MenuMakanan;
use App\Models\TempatMakan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// 1. RUTE PUBLIK (Bisa diakses tanpa login)
Route::get('/', function (Request $request) {
    $totalMenu = MenuMakanan::count();
    $avgRating = TempatMakan::avg('rating_tempat') ?? 0;
    // Beranda hanya menampilkan hero & statistik, tidak perlu query menu lagi di sini
    return view('welcome', compact('totalMenu', 'avgRating'));
});

// Rute Daftar Menu dipindah ke Publik
Route::get('/menu', [UserController::class, 'menu'])->name('user.menu');


// 2. Rute Khusus Admin
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // Import Data
    Route::get('/import-data', [ImportController::class, 'index'])->name('import.index');
    Route::post('/import-data', [ImportController::class, 'process'])->name('import.process');
    
    // Tempat makan
    Route::get('/tempat-makan', [TempatMakanController::class, 'index'])->name('tempat-makan.index');
    Route::get('/tempat-makan/create', [TempatMakanController::class, 'create'])->name('tempat-makan.create');
    Route::post('/tempat-makan', [TempatMakanController::class, 'store'])->name('tempat-makan.store');
    Route::get('/tempat-makan/{id}/edit', [TempatMakanController::class, 'edit'])->name('tempat-makan.edit');
    Route::put('/tempat-makan/{id}', [TempatMakanController::class, 'update'])->name('tempat-makan.update');
    Route::delete('/tempat-makan/{id}', [TempatMakanController::class, 'destroy'])->name('tempat-makan.destroy');
    
    // Menu makanan
    Route::get('/menu-makanan', [MenuMakananController::class, 'index'])->name('menu-makanan.index');
    Route::get('/menu-makanan/create', [MenuMakananController::class, 'create'])->name('menu-makanan.create');
    Route::post('/menu-makanan', [MenuMakananController::class, 'store'])->name('menu-makanan.store');
    Route::get('/menu-makanan/{id}/edit', [MenuMakananController::class, 'edit'])->name('menu-makanan.edit');
    Route::put('/menu-makanan/{id}', [MenuMakananController::class, 'update'])->name('menu-makanan.update');
    Route::delete('/menu-makanan/{id}', [MenuMakananController::class, 'destroy'])->name('menu-makanan.destroy');
    
    // Rute CRUD Kriteria
    Route::get('/kriteria', [KriteriaController::class, 'index'])->name('kriteria.index');
    Route::post('/kriteria/skala', [KriteriaController::class, 'updateSkala'])->name('kriteria.updateSkala');
    Route::get('/kriteria/create', [KriteriaController::class, 'create'])->name('kriteria.create');
    Route::post('/kriteria', [KriteriaController::class, 'store'])->name('kriteria.store');
    Route::get('/kriteria/{id}/edit', [KriteriaController::class, 'edit'])->name('kriteria.edit');
    Route::put('/kriteria/{id}', [KriteriaController::class, 'update'])->name('kriteria.update');
    Route::delete('/kriteria/{id}', [KriteriaController::class, 'destroy'])->name('kriteria.destroy');

    // Rute Pengujian VIKOR (Admin)
    Route::get('/pengujian', [PengujianController::class, 'index'])->name('pengujian.index');
    Route::post('/pengujian/hitung', [PengujianController::class, 'hitung'])->name('pengujian.hitung');
});



// 3. RUTE KHUSUS USER (Wajib Login)
Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/dashboard', function () {
        if (auth()->user()->role == 'admin') return redirect()->route('admin.dashboard'); 
        return redirect('/'); 
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Rute POST untuk memproses hitungan dari sidebar menu
    Route::post('/cari-makanan/hitung', [RekomendasiController::class, 'hitung'])->name('user.rekomendasi.hitung');
});

require __DIR__.'/auth.php';