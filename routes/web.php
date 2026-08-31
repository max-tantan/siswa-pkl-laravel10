<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('perusahaan.index');
});

Route::prefix('perusahaan')
    ->name('perusahaan.')
    ->group(function () {
        Route::get('/', [App\Http\Controllers\PerusahaanController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\PerusahaanController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\PerusahaanController::class, 'store'])->name('store');
        Route::get('/{perusahaan}', [App\Http\Controllers\PerusahaanController::class, 'show'])->name('show');
        Route::get('/{perusahaan}/edit', [App\Http\Controllers\PerusahaanController::class, 'edit'])->name('edit');
        Route::put('/{perusahaan}', [App\Http\Controllers\PerusahaanController::class, 'update'])->name('update');
        Route::delete('/{perusahaan}', [App\Http\Controllers\PerusahaanController::class, 'destroy'])->name('destroy');
    });

Route::prefix('siswa')
    ->name('siswa.')
    ->group(function () {
        Route::get('/', [App\Http\Controllers\SiswaController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\SiswaController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\SiswaController::class, 'store'])->name('store');
        Route::get('/{siswa}', [App\Http\Controllers\SiswaController::class, 'show'])->name('show');
        Route::get('/{siswa}/edit', [App\Http\Controllers\SiswaController::class, 'edit'])->name('edit');
        Route::put('/{siswa}', [App\Http\Controllers\SiswaController::class, 'update'])->name('update');
        Route::delete('/{siswa}', [App\Http\Controllers\SiswaController::class, 'destroy'])->name('destroy');
    });
