<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SoftwareController;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('jwt')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/products', [SoftwareController::class, 'index']);
    Route::get('/products/{id}', [SoftwareController::class, 'show'])->whereNumber('id');
    Route::post('/products', [SoftwareController::class, 'store']);
    Route::put('/products/{id}', [SoftwareController::class, 'update'])->whereNumber('id');
    Route::delete('/products/{id}', [SoftwareController::class, 'destroy'])->whereNumber('id');

    Route::get('/software', [SoftwareController::class, 'index']);
    Route::get('/software/{id}', [SoftwareController::class, 'show'])->whereNumber('id');
    Route::post('/software', [SoftwareController::class, 'store']);
    Route::put('/software/{id}', [SoftwareController::class, 'update'])->whereNumber('id');
    Route::delete('/software/{id}', [SoftwareController::class, 'destroy'])->whereNumber('id');
});