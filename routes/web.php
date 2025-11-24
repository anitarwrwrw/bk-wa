


<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentMasterController;

Route::get('/', function () {
    return view('welcome');
});

// Route Jetstream asli — JANGAN ubah
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // ==============================
    //  ROUTE DATA MASTER SISWA
    // ==============================

    // Halaman daftar siswa
    Route::get('/student-master', [StudentMasterController::class, 'index'])
        ->name('student-master.index');

    // Halaman tambah siswa
    Route::get('/student-master/create', [StudentMasterController::class, 'create'])
        ->name('student-master.create');

    // Simpan data siswa baru
    Route::post('/student-master', [StudentMasterController::class, 'store'])
        ->name('student-master.store');
});
