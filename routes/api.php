<?php
use App\Http\Controllers\Api\PartController;
use App\Http\Controllers\Api\CarController;
use Illuminate\Support\Facades\Route;


Route::apiResource('cars', App\Http\Controllers\Api\CarController::class);
Route::apiResource('parts', App\Http\Controllers\Api\PartController::class);
