<?php

use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;

Route::get('/vendors', [VendorController::class, 'index']);
Route::get('/vendors/create', [VendorController::class, 'create']);
Route::post('/vendors', [VendorController::class, 'store']);

Route::get('/', function () {
    return view('welcome');
});
