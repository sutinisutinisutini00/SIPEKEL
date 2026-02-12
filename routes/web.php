<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// FITUR SAKTI: Login Otomatis Sekali Klik
Route::get('/dev-login/{id}', function ($id) {
    Auth::loginUsingId($id);
    return redirect()->route('dashboard');
})->name('dev.login');


/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (Harus Login Dulu)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // KELAS (CRUD Data Master)
    Route::resource('kelas', KelasController::class)->except(['show']);

    // PENILAIAN KEBERSIHAN
    Route::controller(PenilaianController::class)->group(function () {
        // 1. Rute Statis (Tanpa Parameter) - Taruh di Atas
        Route::get('/penilaian', 'index')->name('penilaian.index');
        Route::get('/penilaian/history', 'index')->name('penilaian.history');
        Route::post('/penilaian', 'store')->name('penilaian.store');

        // 2. Rute Dinamis (Dengan Parameter {id}) - Taruh di Bawah
        // Pastikan urutan ini agar Laravel tidak bingung membedakan URL
        Route::get('/penilaian/create/{id}', 'create')->name('penilaian.create');
        Route::get('/penilaian/export/{id}', 'exportPDF')->name('penilaian.export');
        Route::get('/penilaian/export-excel/{id}', 'exportExcel')->name('penilaian.excel');
    });

    // PROFILE
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });
});

require __DIR__.'/auth.php';