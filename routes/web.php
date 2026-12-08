
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BiodataController;

Route::get('/', [BiodataController::class, 'index'])
    ->name('biodata.form');

Route::post('/simpan', [BiodataController::class, 'simpan'])
    ->name('biodata.simpan');

Route::get('/tampil', [BiodataController::class, 'tampil'])
    ->name('biodata.tampil');
