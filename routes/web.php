<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BiodataController;

Route::get('/', [BiodataController::class, 'index'])
    ->name('biodata.index');

Route::post('/simpan', [BiodataController::class, 'simpan'])
    ->name('biodata.simpan');

Route::get('/hasil', [BiodataController::class, 'hasil'])
    ->name('biodata.hasil');
