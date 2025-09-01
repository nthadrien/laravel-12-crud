<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\todoController;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/todos', [todoController::class,'index'])->name('todos.index');
Route::get('/todos/create', [todoController::class,'create'])->name('todos.create');
Route::get('/todos/{id}', [todoController::class,'details']) -> name('todos.details');
Route::get('/todos/modify/{id}', [todoController::class,'modify']) -> name('todos.modify');

Route::post('/todos', [todoController::class,'store'])->name('todos.store');
Route::post('/todos/modify/{id}', [todoController::class,'modify']) -> name('todos.modify');
Route::delete('/todos/{task}', [todoController::class,'remove'])->name('todos.remove');