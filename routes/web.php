<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Kelas_detailController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Tahun_ajarController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\User_managementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('dashboard', DashboardController::class);
    Route::resource('tahun_ajar', Tahun_ajarController::class);
    Route::resource('jurusan', JurusanController::class);
    Route::resource('kelas', KelasController::class);
    Route::resource('siswa', SiswaController::class);
    Route::get('/siswa/{id}/riwayat-kelas', [SiswaController::class, 'riwayatKelas'])
        ->name('siswa.riwayatKelas');
    Route::resource('kelas_detail', Kelas_detailController::class);
    Route::resource('user_management', User_managementController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
