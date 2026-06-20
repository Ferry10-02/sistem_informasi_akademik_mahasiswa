<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\NilaiController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);
    // KRS routes
    Route::get('/krs', [App\Http\Controllers\KrsController::class, 'index'])->name('krs.index')->middleware('auth');
    Route::post('/krs/distribute', [App\Http\Controllers\KrsController::class, 'distribute'])->name('krs.distribute')->middleware('auth');
    Route::get('/krs/create', [App\Http\Controllers\KrsController::class, 'create'])->name('krs.create')->middleware('auth');
    Route::post('/krs', [App\Http\Controllers\KrsController::class, 'store'])->name('krs.store')->middleware('auth');
    Route::get('/krs/my', [App\Http\Controllers\KrsController::class, 'my'])->name('krs.my')->middleware('auth');
    Route::get('/krs/my/export', [App\Http\Controllers\KrsController::class, 'exportMy'])->name('krs.export')->middleware('auth');
    Route::delete('/krs/{krs}', [App\Http\Controllers\KrsController::class, 'destroy'])->name('krs.destroy')->middleware('auth');
    Route::get('/krs/mata-kuliah/{id}/students', [App\Http\Controllers\KrsController::class, 'studentsByMataKuliah'])->name('krs.students')->middleware('auth');

    Route::resource('mahasiswa', MahasiswaController::class);
    Route::resource('dosen', App\Http\Controllers\DosenController::class)->parameters(['dosen' => 'dosen'])->except(['show']);
    Route::resource('mata-kuliah', MataKuliahController::class)->parameters(['mata-kuliah' => 'mata_kuliah']);
    Route::resource('nilai', NilaiController::class);
});
