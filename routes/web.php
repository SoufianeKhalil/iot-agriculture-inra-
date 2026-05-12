<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TemperatureController;

Route::get('/',        [TemperatureController::class, 'index']);
Route::get('/api/mesures', [TemperatureController::class, 'api']);
Route::get('/export',  [TemperatureController::class, 'export'])->name('export');
