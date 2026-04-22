<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PostController;

Route::get('/', [PostController::class, 'index'])->name('posts.index');
Route::get('/create', [PostController::class, 'create'])->name('posts.create');
Route::post('/store', [PostController::class, 'store'])->name('posts.store');
Route::get('/show/{id}', [PostController::class, 'show'])->name('posts.show');
Route::get('/edit/{id}', [PostController::class, 'edit'])->name('posts.edit');
Route::put('/update/{id}', [PostController::class, 'update'])->name('posts.update');
Route::delete('/delete/{id}', [PostController::class, 'destroy'])->name('posts.destroy');

// PHP Basics Demo
Route::get('/basics', [PostController::class, 'basics']);

