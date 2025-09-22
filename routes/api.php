<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use Illuminate\Support\Facades\Mail;
use App\Mail\ForgetPassword;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AdressController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PruebaController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('addresses', AdressController::class);
    Route::apiResource('orders', OrderController::class);
});
// Store API Routes
Route::get('/products', [ProductController::class, 'get'])->name('products.get');
Route::get('/products/{slug}', [ProductController::class, 'get_by_slug'])->name('products.get_by_slug');
Route::get('/categories', [CategoryController::class, 'get'])->name('categories.get');
Route::get("pruebas-products", [PruebaController::class, 'get_pruebas']);

