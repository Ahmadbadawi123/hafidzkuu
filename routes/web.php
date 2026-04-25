<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\HafalanController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\KriteriaController;
use App\Http\Controllers\SiswaAuthController;

/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| LOGIN (ADMIN + SISWA DALAM 1 FORM)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'formLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

});

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| ================= ADMIN =================
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // SISWA
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa');
    Route::post('/siswa/store', [SiswaController::class, 'store'])->name('siswa.store');
    Route::get('/siswa/edit/{id}', [SiswaController::class, 'edit'])->name('siswa.edit');
    Route::post('/siswa/update/{id}', [SiswaController::class, 'update'])->name('siswa.update');
    Route::delete('/siswa/{id}', [SiswaController::class, 'destroy'])->name('siswa.delete');

    // SAW
    Route::get('/hafalan/saw', [HafalanController::class, 'saw'])->name('hafalan.saw');

    // HAFALAN
    Route::resource('hafalan', HafalanController::class);

    // KRITERIA
    Route::get('/kriteria', [KriteriaController::class, 'index'])->name('kriteria');
    Route::post('/kriteria/store', [KriteriaController::class, 'store'])->name('kriteria.store');
    Route::post('/kriteria/update/{id}', [KriteriaController::class, 'update'])->name('kriteria.update');
    Route::get('/kriteria/delete/{id}', [KriteriaController::class, 'delete'])->name('kriteria.delete');

    /*
    |--------------------------------------------------------------------------
    | LAPORAN
    |--------------------------------------------------------------------------
    */
    Route::prefix('laporan')->name('laporan.')->group(function () {

        Route::get('/siswa', [LaporanController::class, 'siswa'])->name('siswa');
        Route::get('/siswa/pdf', [LaporanController::class, 'siswaPdf'])->name('siswa.pdf');

        Route::get('/ujian', [LaporanController::class, 'ujian'])->name('ujian');
        Route::get('/ujian/pdf', [LaporanController::class, 'ujianPdf'])->name('ujian.pdf');

        Route::get('/saw', [LaporanController::class, 'saw'])->name('saw');

        // RAPOR
        Route::get('/rapor', [LaporanController::class, 'pilihRapor'])->name('rapor');
        Route::get('/rapor/{id}', [LaporanController::class, 'rapor'])->name('rapor.show');
        Route::get('/rapor/{id}/pdf', [LaporanController::class, 'raporPdf'])->name('rapor.pdf');
    });

    // PENGATURAN
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan');
});

/*
|--------------------------------------------------------------------------
| ================= SISWA =================
|--------------------------------------------------------------------------
*/
Route::prefix('siswa')->group(function () {

    Route::get('/dashboard', [SiswaAuthController::class, 'dashboard'])->name('siswa.dashboard');

    Route::post('/logout', function () {
        session()->flush();
        return redirect('/login');
    })->name('siswa.logout');

});