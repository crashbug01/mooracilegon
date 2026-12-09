<?php

use App\Http\Controllers\alternatif;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\formsController;
use App\Http\Controllers\kriteria;
use App\Http\Controllers\mKeputusan;
use App\Http\Controllers\PageController;
use App\Http\Controllers\tablesController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'homepage'])->name('home');
Route::get('/information', [PageController::class, 'information'])->name('information');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.attempt');

    Route::get('/signup', [AuthController::class, 'showSignup'])->name('signup');
    Route::post('/signup', [AuthController::class, 'signup'])->middleware('throttle:5,1')->name('signup.store');
});

/*
|--------------------------------------------------------------------------
| Area admin (wajib login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Formulir
    Route::get('/form-alternatif', [formsController::class, 'falternatif']);
    Route::get('/form-kriteria', [formsController::class, 'fkriteria']);
    Route::get('/form-mkeputusan', [formsController::class, 'fMKeputusan']);
    Route::get('/form-matriks-massal', [formsController::class, 'fMatriksMassal']);

    // Tabel dan hasil
    Route::get('/tabel-alternatif', [tablesController::class, 'talternatif']);
    Route::get('/tabel-kriteria', [tablesController::class, 'tkriteria']);
    Route::get('/tabel-mkeputusan', [tablesController::class, 'tMKeputusan']);
    Route::get('/tabel-normalisasi', [tablesController::class, 'tnormalisasi']);
    Route::get('/tabel-optimasi', [tablesController::class, 'toptimasi']);
    Route::get('/tabel-rangking', [tablesController::class, 'trangking']);

    // Alternatif (sekolah)
    Route::post('storealternatif', [alternatif::class, 'storealternatif'])->name('alternatif.storealternatif');
    Route::get('alternatif/edit/{alternatif}', [alternatif::class, 'editalternatif'])->name('alternatif.editalternatif');
    Route::put('alternatif/update/{alternatif}', [alternatif::class, 'updatealternatif'])->name('alternatif.updatealternatif');
    Route::delete('alternatif/delete/{alternatif}', [alternatif::class, 'destroyalternatif'])->name('alternatif.destroyalternatif');

    // Kriteria
    Route::post('storekriteria', [kriteria::class, 'storekriteria'])->name('kriteria.storekriteria');
    Route::get('kriteria/edit/{kriteria}', [kriteria::class, 'editkriteria'])->name('kriteria.editkriteria');
    Route::put('kriteria/update/{kriteria}', [kriteria::class, 'updatekriteria'])->name('kriteria.updatekriteria');
    Route::delete('kriteria/destroy/{kriteria}', [kriteria::class, 'destroykriteria'])->name('kriteria.destroykriteria');

    // Matriks keputusan
    Route::post('storemkeputusan', [mKeputusan::class, 'storemkeputusan'])->name('mkeputusan.storemkeputusan');
    Route::post('storematriksmassal', [mKeputusan::class, 'storemassal'])->name('mkeputusan.storemassal');
    Route::get('mkeputusan/edit/{mKeputusan}', [mKeputusan::class, 'editmkeputusan'])->name('mkeputusan.editmkeputusan');
    Route::put('mkeputusan/update/{mKeputusan}', [mKeputusan::class, 'updatemkeputusan'])->name('mkeputusan.updatemkeputusan');
    Route::delete('mkeputusan/destroy/{mKeputusan}', [mKeputusan::class, 'destroymkeputusan'])->name('mkeputusan.destroymkeputusan');
});
