<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AssistantController;
use App\Http\Controllers\DelivierController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\UserController;

Route::middleware(["auth:admin"])->group(function() {
    Route::get('/adminPanel', [AdminController::class, "adminPanel"])->name("adminPanel");

    Route::get('/addAssistant', [AdminController::class, "addAssistant"])->name("addAssistant");
    Route::post('/addAssistantPost', [AdminController::class, "addAssistantPost"])->name("addAssistantPost");
    Route::post('/deleteAssistantPost', [AdminController::class, "deleteAssistantPost"])->name("deleteAssistantPost");

    Route::get('/addDelivier', [AdminController::class, "addDelivier"])->name("addDelivier");
    Route::post('/addDelivierPost', [AdminController::class, "addDelivierPost"])->name("addDelivierPost");
    Route::post('/deleteDelivierPost', [AdminController::class, "deleteDelivierPost"])->name("deleteDelivierPost");

    Route::get('/addPickUpPoint', [AdminController::class, "addPickUpPoint"])->name("addPickUpPoint");
    Route::get('/editPickUpPoint', [AdminController::class, "editPickUpPoint"])->name("editPickUpPoint");

    Route::post('/addPickUpPointPost', [AdminController::class, "addPickUpPointPost"])->name("addPickUpPointPost");
    Route::post('/editPickUpPointPost', [AdminController::class, "editPickUpPointPost"])->name("editPickUpPointPost");
    Route::post('/deletePickUpPointPost', [AdminController::class, "deletePickUpPointPost"])->name("deletePickUpPointPost");
});

Route::middleware(["auth:delivier"])->group(function() {
    Route::get('/delivierPanel', [DelivierController::class, "delivierPanel"])->name("delivierPanel");

    Route::post('/cancellOrder', [DelivierController::class, "cancellOrder"])->name("cancellOrder");

    Route::post('/takeOrder', [DelivierController::class, "takeOrder"])->name("takeOrder");
    Route::post('/deliveredOrder', [DelivierController::class, "deliveredOrder"])->name("deliveredOrder");

    Route::post('/takeReturnOrder', [DelivierController::class, "takeReturnOrder"])->name("takeReturnOrder");
    Route::post('/deliveredReturnOrder', [DelivierController::class, "deliveredReturnOrder"])->name("deliveredReturnOrder");
});

Route::middleware(["auth:assistant"])->group(function() {
    Route::get('/assistantPanel', [AssistantController::class, "assistantPanel"])->name("assistantPanel");

    Route::post('/acceptOrder', [AssistantController::class, "acceptOrder"])->name("acceptOrder");
    Route::post('/denyOrder', [AssistantController::class, "denyOrder"])->name("denyOrder");
    Route::post('/returnDoing', [AssistantController::class, "returnDoing"])->name("returnDoing");
    Route::post('/issueOrder', [AssistantController::class, "issueOrder"])->name("issueOrder");
});

Route::middleware(["auth"])->group(function() {
    Route::post('/buyPost', [ProductController::class, "buyPost"])->name("buyPost");

    Route::get('/general', [ProductController::class, "index"])->name("main");
    Route::get('/createProduct', [ProductController::class, "createProduct"])->name("createProduct");
    Route::get('/showProduct/{id}', [ProductController::class, "showProduct"])->name("showProduct");
    Route::get('/editProduct/{id}', [ProductController::class, "editProduct"])->name("editProduct");

    Route::post('/editProductPost', [ProductController::class, "editProductPost"])->name("editProductPost");
    Route::post('/createProductPost', [ProductController::class, "createProductPost"])->name("createProductPost");
    Route::post('/deleteProduct', [ProductController::class, "deleteProduct"])->name("deleteProduct");
    Route::post('/sendProduct', [UserController::class, "sendProduct"])->name("sendProduct");
    Route::post('/returnProduct', [UserController::class, "returnProduct"])->name("returnProduct");
    Route::post('/relistProduct', [UserController::class, "relistProduct"])->name("relistProduct");

    Route::get('/payment/createForm', [PaymentController::class, 'createForm'])->name('payment.createForm');
    Route::post('/payment/create', [PaymentController::class, 'create'])->name('payment.create');
    Route::post('/payment/webhook', [PaymentController::class, 'webhook'])->name('payment.webhook');

    Route::get('/rate', [UserController::class, "rate"])->name("rate");
    Route::post('/ratePost', [UserController::class, "ratePost"])->name("ratePost");

    Route::get('/profile/{id}', [UserController::class, "profile"])->name("profile");
    Route::post('/selectPickUpPoint', [UserController::class, "selectPickUpPoint"])->name("selectPickUpPoint");
    Route::post('/logout', [AuthController::class, "logout"])->name("logout");
});

Route::middleware(["guest"])->group(function() {
    Route::get('/', [AuthController::class, "guest"])->name("guest");
    Route::get('/register', [AuthController::class, "register"])->name("register");
    Route::get('/login', [AuthController::class, "login"])->name("login");

    Route::post('/registerPost', [AuthController::class, "registerPost"])->name("registerPost");
    Route::post('/loginPost', [AuthController::class, "loginPost"])->name("loginPost");
    Route::get('/personalLogin', [AuthController::class, "loginPersonal"])->name("personalLogin");
    Route::post('/personalLoginPost', [AuthController::class, "loginPersonalPost"])->name("loginPersonalPost");
});
