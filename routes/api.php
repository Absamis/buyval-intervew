<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post("/login", [AuthController::class, "login"]);

Route::middleware(["auth:sanctum"])->group(function(){
    Route::post("products", [ProductController::class, "store"]);
    Route::get("products", [ProductController::class, "index"]);
});