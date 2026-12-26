<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


use App\Http\Controllers\Api\IntegrationTransferApiController;

Route::prefix('integration/v1')->middleware(function ($request, $next) {
    $secret = (string) config('services.stock_integration.shared_secret');
    $provided = (string) $request->header('X-Integration-Key');

    abort_if($secret === '' || !hash_equals($secret, $provided), 401, 'Invalid integration credentials.');

    return $next($request);
})->group(function () {
    Route::post('/transfers', [IntegrationTransferApiController::class, 'store']);
    Route::patch('/transfers/{uuid}/status', [IntegrationTransferApiController::class, 'updateStatus']);
});
