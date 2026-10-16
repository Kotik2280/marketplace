<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BaseController;

Route::get('/', [BaseController::class, "index"])->name("main");
Route::get('/createProduct', [BaseController::class, "createProduct"])->name("createProduct");
Route::post('/createProductPost', [BaseController::class, "createProductPost"])->name("createProductPost");
Route::post('/deleteProduct', [BaseController::class, "deleteProduct"])->name("deleteProduct");
