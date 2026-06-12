<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AlarmController;
use App\Http\Controllers\ScanController;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Protected routes (require valid Sanctum token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('alarms', AlarmController::class);

    Route::post('/alarms/{alarm}/scan-target', [ScanController::class, 'setScanTarget']);
    Route::post('/scan/verify',                [ScanController::class, 'verify']);
});