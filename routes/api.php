<?php

use App\Http\Controllers\Api\LeconController;
use App\Http\Controllers\Api\MatiereController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::name('api.')->group(function () {
    Route::apiResource('lecons', LeconController::class)->only(['index', 'show']);
    Route::apiResource('matieres', MatiereController::class)->only(['index', 'show']);
});
