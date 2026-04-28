<?php
use App\Http\Controllers\Api\ApiReportController;
use Illuminate\Support\Facades\Route;
use function Pest\Laravel\get;

Route::get('/ranges',           [ApiReportController::class, 'ranges']);
Route::post('/reports/extract', [ApiReportController::class, 'extract']);
Route::get('/reports',          [ApiReportController::class, 'reports']);
Route::post('/reports',         [ApiReportController::class, 'store']);
Route::get('/reports/{id}',     [ApiReportController::class, 'show']);
Route::delete('/reports/{id}',  [ApiReportController::class, 'destroy']);
