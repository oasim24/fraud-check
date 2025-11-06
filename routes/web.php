<?php


use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

Route::post('/getdata', [TestController::class ,'phone'])->name('getbyphone');

Route::get('/', function () {
    return view('welcome');
});
