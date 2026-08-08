<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\FktpController;
use App\Http\Controllers\GrafikController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RiwayatImportController;

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Import
|--------------------------------------------------------------------------
*/

Route::get('/import', [ImportController::class, 'index'])
    ->name('import.index');

Route::post('/import', [ImportController::class, 'store'])
    ->name('import.store');

/*
|--------------------------------------------------------------------------
| Data Klaim
|--------------------------------------------------------------------------
*/

Route::get('/claims', [ClaimController::class, 'index'])
    ->name('claims.index');

/*
|--------------------------------------------------------------------------
| FKTP
|--------------------------------------------------------------------------
*/

Route::get('/fktp', [FktpController::class, 'index'])
    ->name('fktps.index');

Route::get('/fktp/{fktp}', [FktpController::class, 'show'])
    ->name('fktps.show');

/*
|--------------------------------------------------------------------------
| Grafik
|--------------------------------------------------------------------------
*/

Route::get('/grafik', [GrafikController::class, 'index'])
    ->name('grafik.index');

/*
|--------------------------------------------------------------------------
| Riwayat Import
|--------------------------------------------------------------------------
*/

Route::get('/riwayat-import', [RiwayatImportController::class, 'index'])
    ->name('riwayat.index');

/*
|--------------------------------------------------------------------------
| Export
|--------------------------------------------------------------------------
*/

Route::get('/export/excel', [ReportController::class, 'exportClaimsExcel'])
    ->name('export.excel');

Route::get('/export/pdf', [ReportController::class, 'pdf'])
    ->name('export.pdf');