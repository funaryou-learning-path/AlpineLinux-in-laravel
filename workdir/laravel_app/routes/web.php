<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('post')->group(function () {
    Route::get('/' ,[PostController::class,'index'])->name('post.index');
    Route::post('/', [PostController::class,'store'])->name('post.store');
    Route::delete('/{id}',[PostController::class,'delete'])->name('post.delete');
});