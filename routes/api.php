<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TransportRequestController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
	Route::apiResource('products', ProductController::class)->only(['index', 'show']);
	Route::apiResource('categories', CategoryController::class);
	Route::apiResource('orders', OrderController::class)->only(['index', 'show']);
	Route::apiResource('transport-requests', TransportRequestController::class)->only(['index', 'show']);
	Route::apiResource('reviews', ReviewController::class)->only(['index', 'show']);
	Route::get('dashboard', [DashboardController::class, 'index']);

	Route::middleware('role:producer')->group(function () {
		Route::apiResource('products', ProductController::class)->only(['store', 'update', 'destroy']);
	});

	Route::middleware('role:buyer')->group(function () {
		Route::post('orders', [OrderController::class, 'store']);
		Route::delete('orders/{order}', [OrderController::class, 'destroy']);
		Route::apiResource('reviews', ReviewController::class)->only(['store', 'update', 'destroy']);
	});

	Route::middleware('role:buyer,producer')->group(function () {
		Route::apiResource('transport-requests', TransportRequestController::class)->only(['store', 'destroy']);
	});

	Route::middleware('role:transporter')->group(function () {
		Route::apiResource('transport-requests', TransportRequestController::class)->only(['update']);
		Route::apiResource('deliveries', DeliveryController::class)->only(['index', 'store', 'show', 'update']);
	});
});
