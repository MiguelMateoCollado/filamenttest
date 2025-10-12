<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\CategoriasController;
use App\Http\Controllers\AdressController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CarritoController;

Route::post("/register", [AuthController::class, "register"]);
Route::post("/login", [AuthController::class, "login"]);
Route::post("/forgot-password", [
    PasswordResetController::class,
    "sendResetLinkEmail",
]);

Route::middleware("auth:sanctum")->group(function () {
    Route::get("/user", [AuthController::class, "user"]);
    Route::post("/logout", [AuthController::class, "logout"]);
    Route::apiResource("addresses", AdressController::class);
    Route::apiResource("orders", OrderController::class);
});
// Store API Routes

// Carrito (no requiere autenticación, usa session_id)
Route::prefix("carrito")->group(function () {
    Route::get("/", [CarritoController::class, "index"]);
    Route::post("/", [CarritoController::class, "store"]);
    Route::post("/combinar", [CarritoController::class, "combinar"]);
    Route::delete("/delete", [CarritoController::class, "eliminar"]);
    Route::post("/update", [CarritoController::class, "disminuir"]);
});

Route::get("/categorias", [CategoriasController::class, "get"])->name(
    "categories.get",
);
Route::get("/productos", [
    ProductController::class,
    "get_products_api_coop",
])->name("productos.get");

Route::post("register_by_phone", [
    AuthController::class,
    "registerByPhone",
])->name("register_by_phone.get");
