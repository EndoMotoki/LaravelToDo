<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// Routeはどこのコントローラーに渡すかどうかが責任範囲
Route::get('/todos',[TodoController::class,'index']);

// タスク作成
Route::get('/todos/create',[TodoController::class,'create']);

// タスク編集
Route::get('/todos/edit/{id}',[TodoController::class,'edit']);

// タスク更新
Route::post('/todos/update/{id}',[TodoController::class,'update'])->name('todos.update');

// タスク削除
Route::post('/todos/delete/{id}',[TodoController::class,'delete'])->name('todos.delete');

// タスク作成
Route::post('/todos/add',[TodoController::class,'add'])->name('todos.add');
