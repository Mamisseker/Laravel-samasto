<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\StudentController;

Route::post('/login', [UserController::class, 'signIn']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/rooms', [RoomController::class, 'index']);
    Route::get('/students', [StudentController::class, 'index']);

    Route::middleware('role:admin')->group(function () {
        Route::post('/rooms', [RoomController::class, 'store']);
        Route::delete('/rooms/{id}', [RoomController::class, 'destroy']);
        Route::post('/students', [StudentController::class, 'store']);
        Route::put('/students/{id}/settle', [StudentController::class, 'settle']);
    });
});
