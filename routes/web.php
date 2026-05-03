<?php

use App\Http\Controllers\user;
use App\Http\Controllers\mKeputusan;
use App\Http\Controllers\tablesController;
use App\Http\Controllers\formsController;
use App\Http\Controllers\alternatif;
use App\Http\Controllers\kriteria;
use Illuminate\Support\Facades\Route;

route::get('/', [user::class, 'homepage']);
route::get('/information', [user::class, 'information']);
route::get('/contact', [user::class, 'contact']);
route::get('/login', [user::class, 'login']);
route::get('/signup', [user::class, 'signup']);

route::get('/form-alternatif', [formsController::class, 'falternatif']);
route::get('/form-kriteria', [formsController::class, 'fkriteria']);
route::get('/form-mkeputusan', [formsController::class, 'fMKeputusan']);

route::get('/tabel-alternatif', [tablesController::class, 'talternatif']);
route::get('/tabel-kriteria', [tablesController::class, 'tkriteria']);
route::get('/tabel-mkeputusan', [tablesController::class, 'tMKeputusan']);
route::get('/tabel-normalisasi', [tablesController::class, 'tnormalisasi']);
route::get('/tabel-optimasi', [tablesController::class, 'toptimasi']);
route::get('/tabel-rangking', [tablesController::class, 'trangking']);

route::post('storealternatif', [alternatif::class, 'storealternatif'])->name('alternatif.storealternatif');
route::get('alternatif/edit/{alternatif}', [alternatif::class, 'editalternatif'])->name('alternatif.editalternatif');
route::put('alternatif/update/{alternatif}', [alternatif::class, 'updatealternatif'])->name('alternatif.updatealternatif');
route::delete('alternatif/delete/{alternatif}', [alternatif::class, 'destroyalternatif'])->name('alternatif.destroyalternatif');

route::post('storekriteria', [kriteria::class, 'storekriteria'])->name('kriteria.storekriteria');
route::get('kriteria/edit/{kriteria}', [kriteria::class, 'editkriteria'])->name('kriteria.editkriteria');
route::put('kriteria/update/{kriteria}', [kriteria::class, 'updatekriteria'])->name('kriteria.updatekriteria');
route::delete('kriteria/destroy/{kriteria}', [kriteria::class, 'destroykriteria'])->name('kriteria.destroykriteria');

route::post('storemkeputusan', [mKeputusan::class, 'storemkeputusan'])->name('mkeputusan.storemkeputusan');
route::get('mkeputusan/edit/{mKeputusan}', [mKeputusan::class, 'editmkeputusan'])->name('mkeputusan.editmkeputusan');
route::put('mkeputusan/update/{mKeputusan}', [mKeputusan::class, 'updatemkeputusan'])->name('mkeputusan.updatemkeputusan');
route::delete('mkeputusan/destroy/{mKeputusan}', [mKeputusan::class, 'destroymkeputusan'])->name('mkeputusan.destroymkeputusan');