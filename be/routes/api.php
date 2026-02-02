<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TodoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post("/auth/register", [AuthController::class, "register"]);
Route::post("/auth/login", [AuthController::class, "login"]);
Route::post("/todo/add", [TodoController::class, "addTodo"]);

Route::middleware(["admin"])->group(function(){
    Route::get("/todo/get", [TodoController::class, "getTodos"]);
    Route::get("/todo/get/{id}", [TodoController::class, "getTodoDetail"]);
    Route::delete("/todo/delete/{id}", [TodoController::class, "deleteTodo"]);
    Route::post("/todo/open/{id}", [TodoController::class, "isOpen"]);
    Route::get("/todo/download/{id}", [TodoController::class, "downloadFile"]);



});
