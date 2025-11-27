<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;


Route::get('/users', function () {
    return 'Hello World';
});

Route::post("/create",[userController::class, "createUser"]);
Route::get("/",[userController::class, "getUser"]);
Route::get("/getall",[userController::class, "getUsers"]);
Route::get("/users/{id}", [UserController::class, 'getUserById']);
Route::put("/update/{id}", [UserController::class, 'updateUser']);
Route::delete("/delete/{id}", [UserController::class, 'deleteUser']);