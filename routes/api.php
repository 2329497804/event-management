<?php

use App\Http\Controllers\Api\AttendeeController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EventController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// php artisan install:api

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum');

Route::apiResource('events', EventController::class)
    ->only('index', 'show');
Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
    Route::apiResource('events', EventController::class)
        ->except('index', 'show');
});


Route::apiResource('events.attendees', AttendeeController::class)
    ->scoped()
    ->only('index', 'show'); // attendee 必须属于当前 event
Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
    Route::apiResource('events.attendees', AttendeeController::class)
        ->scoped()
        ->only('store', 'destroy');
});
