<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'me']);

    // IMPORTANT: this must be registered BEFORE the apiResource route,
    // otherwise "export/csv" is captured by the {employee} route model binding.
    Route::get('/employees/export/csv', [EmployeeController::class, 'exportCsv']);
    Route::apiResource('employees', EmployeeController::class);
});
