<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get("/user", function (Request $request) {
    return $request->user();
})->middleware("auth:sanctum");

Route::post("/register", [UserController::class, "store"])->name("register");
Route::post("/login", [UserController::class, "login"])->name("login");
Route::get("/me/{id}", [UserController::class, "show"])->name("me.show");
Route::get("/points/{id}", [UserController::class, "points"])->name("points");
