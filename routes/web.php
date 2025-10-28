<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TasksController;

Route::get('/', function () {
    return redirect('/tasks');
});

Route::get("/tasks", [TasksController::class, "index"]);
Route::post("/tasks", [TasksController::class, "store"]);
Route::put("/tasks/{id}", [TasksController::class, "update"]);
Route::delete("/tasks/{id}", [TasksController::class, "destroy"]);
