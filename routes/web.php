<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;

Route::middleware(["auth"])->group(function() {
    Route::get('/general', [ProductController::class, "index"])->name("main");
    Route::get('/createProduct', [ProductController::class, "createProduct"])->name("createProduct");
    Route::get('/showProduct/{id}', [ProductController::class, "showProduct"])->name("showProduct");
    Route::get('/editProduct/{id}', [ProductController::class, "editProduct"])->name("editProduct");

    Route::post('/editProductPost', [ProductController::class, "editProductPost"])->name("editProductPost");
    Route::post('/createProductPost', [ProductController::class, "createProductPost"])->name("createProductPost");
    Route::post('/deleteProduct', [ProductController::class, "deleteProduct"])->name("deleteProduct");

    Route::get('/profile/{id}', [ProductController::class, "profile"])->name("profile");
    Route::post('/logout', [AuthController::class, "logout"])->name("logout");
});

Route::middleware(["guest"])->group(function() {
    Route::get('/', [AuthController::class, "guest"])->name("guest");
    Route::get('/register', [AuthController::class, "register"])->name("register");
    Route::get('/login', [AuthController::class, "login"])->name("login");

    Route::post('/registerPost', [AuthController::class, "registerPost"])->name("registerPost");
    Route::post('/loginPost', [AuthController::class, "loginPost"])->name("loginPost");
});
