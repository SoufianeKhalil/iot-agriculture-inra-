<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TemperatureController;

Route::post('/mesures', [TemperatureController::class, 'store']);
