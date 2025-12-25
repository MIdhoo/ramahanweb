<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\JournalController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| PUBLIC JOURNAL
|--------------------------------------------------------------------------
*/
Route::get('/journals', [JournalController::class, 'index']);
Route::get('/journals/{uuid}', [JournalController::class, 'show']);

/*
|--------------------------------------------------------------------------
| JWT PROTECTED
|--------------------------------------------------------------------------
*/
Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);

    Route::post('/journals', [JournalController::class, 'store']);
    Route::put('/journals/{uuid}', [JournalController::class, 'update']);
    Route::delete('/journals/{uuid}', [JournalController::class, 'destroy']);
});
