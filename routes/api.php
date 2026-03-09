<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ApplicationsInstrumentDataController;
use App\Http\Controllers\AuthenticateController;
use App\Http\Controllers\RegimenController;
use App\Http\Controllers\RegimenInstrumentDataController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login',[AuthenticateController::class, 'login']);

Route::get('/ping', function () {
    return response()->json([
        'status' => 'success',
        'laravel' => app()->version()
    ]);
});

Route::get('/user', function (Request $request) {
    // return $request->user();
    return auth()->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->prefix('applications')->group(function () {
    Route::get('/', [ApplicationController::class, 'index']);
    Route::get('/{id}/pdf', [ApplicationController::class, 'pdf']);
    Route::get('/{folio}', [ApplicationController::class, 'show']);
    Route::post('/', [ApplicationController::class, 'store']);
});

Route::middleware('auth:sanctum')->prefix('applications_instrument')->group(function () {
    Route::post('/', [ApplicationsInstrumentDataController::class, 'store']);
});

Route::middleware('auth:sanctum')->prefix('regimens')->group(function () {
    Route::get('/', [RegimenController::class, 'index']);
    Route::get('/{id}/pdf', [RegimenController::class, 'pdf']);
    Route::post('/', [RegimenController::class, 'store']);
});

Route::middleware('auth:sanctum')->prefix('regimens_instrument')->group(function () {
    Route::post('/', [RegimenInstrumentDataController::class, 'store']);
});