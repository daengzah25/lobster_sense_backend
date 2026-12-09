<?php

use App\Http\Controllers\Api\AlertController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DeviceController;
use App\Http\Controllers\Api\DeviceFeedController;
use App\Http\Controllers\Api\FeedingController;
use App\Http\Controllers\Api\SensorController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/google', [AuthController::class, 'google']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/devices', [DeviceController::class, 'index']);
    Route::get('/devices/{device}/latest', [DeviceController::class, 'latest']);
    Route::get('/devices/{device}/readings', [DeviceController::class, 'readings']);

    Route::get('/devices/{device}/feeding-schedules', [FeedingController::class, 'schedules']);
    Route::post('/devices/{device}/feeding-schedules', [FeedingController::class, 'storeSchedule']);
    Route::put('/feeding-schedules/{schedule}', [FeedingController::class, 'updateSchedule']);
    Route::delete('/feeding-schedules/{schedule}', [FeedingController::class, 'destroySchedule']);

    Route::post('/devices/{device}/feed-now', [FeedingController::class, 'feedNow']);
    Route::get('/devices/{device}/feed-logs', [FeedingController::class, 'logs']);

    Route::get('/devices/{device}/alerts', [AlertController::class, 'index']);
    Route::post('/devices/{device}/alerts/read-all', [AlertController::class, 'markAllRead']);
    Route::post('/alerts/{alert}/read', [AlertController::class, 'markRead']);
    Route::get('/devices/{device}/alert-settings', [AlertController::class, 'showSettings']);
    Route::put('/devices/{device}/alert-settings', [AlertController::class, 'updateSettings']);
});

Route::prefix('device')->middleware('device.auth')->group(function () {
    Route::get('/sync', [DeviceFeedController::class, 'sync']);
    Route::post('/feed-logs/{feedLog}/complete', [DeviceFeedController::class, 'complete']);
    Route::post('/feed-report', [DeviceFeedController::class, 'report']);
});

Route::middleware('device.auth')->group(function () {
    Route::post('/sensor', [SensorController::class, 'store']);
});