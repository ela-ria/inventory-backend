<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventoryController;

Route::get('/inventory/training-data', [InventoryController::class, 'trainingData']);
Route::get('/inventory/predict-list', [InventoryController::class, 'predictList']);