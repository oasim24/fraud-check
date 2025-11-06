<?php

use Illuminate\Support\Facades\Route;
use Softrang\FraudCheck\Http\Controllers\FraudCheckController;

Route::post('/fraud-check', [FraudCheckController::class, 'phone']);
