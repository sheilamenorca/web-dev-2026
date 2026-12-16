<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\TrashController;


Route::group(['prefix' => 'users', 'as' => 'users.'], function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::get('/create', [UserController::class, 'create'])->name('create');
    Route::post('/', [UserController::class, 'store'])->name('store');
    Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
    Route::put('/{user}', [UserController::class, 'update'])->name('update');
    Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
});


Route::group(['prefix' => 'blogs', 'as' => 'blogs.'], function () {
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::get('/create', [BlogController::class, 'create'])->name('create');
    Route::post('/', [BlogController::class, 'store'])->name('store');
    Route::get('/{blog}/edit', [BlogController::class, 'edit'])->name('edit');
    Route::put('/{blog}', [BlogController::class, 'update'])->name('update');
    Route::get('/{blog}', [BlogController::class, 'show'])->name('show');
    Route::delete('/{blog}', [BlogController::class, 'destroy'])->name('destroy');
});

Route::group(['prefix' => 'blogs/{blog}/comments', 'as' => 'comments.'], function () {
    Route::post('/', [BlogController::class, 'storeComment'])->name('store');
    Route::delete('/{comment}', [BlogController::class, 'destroyComment'])->name('destroy');
});


Route::group(['prefix' => 'trash', 'as' => 'trash.'], function () {
    Route::get('/', [TrashController::class, 'index'])->name('index');
    Route::patch('/users/{id}/restore', [TrashController::class, 'restoreUser'])->name('users.restore');
    Route::delete('/users/{id}', [TrashController::class, 'forceDeleteUser'])->name('users.delete');
    Route::patch('/blogs/{id}/restore', [TrashController::class, 'restoreBlog'])->name('blogs.restore');
    Route::delete('/blogs/{id}', [TrashController::class, 'forceDeleteBlog'])->name('blogs.delete');
});