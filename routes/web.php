<?php 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\SiswaController;

Route::get('/halo', function () { 
    return 'Halo, selamat datang di Praktikum Pemrograman Web UIN Salatiga!'; 
});

Route::get('/profil/{nama}', function ($nama) { 
    return 'Ini adalah halaman profil: ' . $nama; 
}); 

// Route mengarah ke method index 
Route::get('/mahasiswa', [MahasiswaController::class, 'index']); 

// Route mengarah ke method detail dengan parameter 
Route::get('/mahasiswa/{nim}', [MahasiswaController::class, 'detail']);

// route daftar dosen
Route::get('/dosen', [DosenController::class, 'daftarDosen']);

// route profil dosen dengan parameter
Route::get('/dosen/{nidn}', [DosenController::class, 'profilDosen']);

Route::get('/', [SiswaController::class, 'index']);

Route::get('/create', [SiswaController::class, 'create']);

Route::post('/store', [SiswaController::class, 'store']);

Route::get('/edit/{id}', [SiswaController::class, 'edit']);

Route::put('/update/{id}', [SiswaController::class, 'update']);

Route::delete('/delete/{id}', [SiswaController::class, 'destroy']);