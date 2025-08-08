<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('\user\predict');
});

use App\Http\Controllers\user\PredictionController;

Route::post('/predict', [PredictionController::class, 'predict'])->name('predict.store');
