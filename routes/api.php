<?php

// use App\Http\Controllers\GatewayController;
// use App\Http\Controllers\MonitoringController;
// use App\Http\Controllers\ServiceController;
// use Illuminate\Support\Facades\Route;

// Route::get('/health', [MonitoringController::class, 'health']);
// Route::get('/metrics', [MonitoringController::class, 'metrics']);
// Route::get('/gateway/services', [ServiceController::class, 'index']);

// // این route باید آخرین route باشد
// Route::any('/{service}/{path?}', [GatewayController::class, 'handleRequest'])
//     ->where('path', '.*')
//     ->name('gateway.proxy');


use App\Http\Controllers\GatewayController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

// این routeها بدون احراز هویت
Route::get('/health', [MonitoringController::class, 'health']);
Route::get('/metrics', [MonitoringController::class, 'metrics']);

// این routeها با احراز هویت (موقتاً غیرفعال)
// Route::middleware('gateway.auth')->group(function () {
Route::get('/gateway/services', [ServiceController::class, 'index']);

// این route باید آخرین route باشد
Route::any('/{service}/{path?}', [GatewayController::class, 'handleRequest'])
    ->where('path', '.*')
    ->name('gateway.proxy');
// });
