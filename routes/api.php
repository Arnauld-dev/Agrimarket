<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TransportRequestController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
	Route::apiResource('products', ProductController::class)->only(['index', 'show']);
	Route::get('categories', [CategoryController::class, 'index']);
	Route::get('categories/{category}', [CategoryController::class, 'show']);
	Route::middleware('role:admin')->group(function () {
		Route::apiResource('admin/categories', AdminCategoryController::class);
		Route::apiResource('admin/users', AdminUserController::class);
	});
	Route::apiResource('orders', OrderController::class)->only(['index', 'show']);
	Route::apiResource('transport-requests', TransportRequestController::class)->only(['index', 'show']);
	Route::apiResource('reviews', ReviewController::class)->only(['index', 'show']);
	Route::get('dashboard', [DashboardController::class, 'index']);

	Route::middleware('role:producer')->group(function () {
		Route::apiResource('products', ProductController::class)->only(['store', 'update', 'destroy']);
		Route::get('producer/products', [ProductController::class, 'producerIndex']);
		Route::post('producer/products', [ProductController::class, 'producerStore']);
		Route::get('producer/products/{product}', [ProductController::class, 'producerShowApi']);
		Route::put('producer/products/{product}', [ProductController::class, 'producerUpdate']);
		Route::patch('producer/products/{product}', [ProductController::class, 'producerUpdate']);
		Route::delete('producer/products/{product}', [ProductController::class, 'producerDestroy']);
		Route::apiResource('producer/farms', \App\Http\Controllers\ProducerFarmController::class);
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
		Route::apiResource('vehicles', \App\Http\Controllers\TransporterVehicleController::class);
		Route::apiResource('transporter/vehicles', \App\Http\Controllers\TransporterVehicleController::class);
		Route::apiResource('transport-requests', TransportRequestController::class)->only(['update']);
		Route::apiResource('deliveries', DeliveryController::class)->only(['index', 'store', 'show', 'update']);
	});
});
