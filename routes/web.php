<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/template/download', [DashboardController::class, 'downloadTemplate'])->name('template.download');
Route::post('/import', [DashboardController::class, 'import'])->name('import');
Route::post('/weights', [DashboardController::class, 'updateWeights'])->name('weights.update');
Route::post('/student/{id}/toggle', [DashboardController::class, 'toggleStudent'])->name('student.toggle');

Route::get('/export/pdf', [ExportController::class, 'exportPdf'])->name('export.pdf');
Route::get('/export/excel', [ExportController::class, 'exportExcel'])->name('export.excel');

Route::post('/delete-all', [DashboardController::class, 'deleteAll'])->name('delete.all');
