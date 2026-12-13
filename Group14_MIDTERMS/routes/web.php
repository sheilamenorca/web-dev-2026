<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\TrashController;

Route::get('/users', [UserController::class, 'index'])
    ->name('users.index');

Route::get('/users/create', [UserController::class, 'create'])
    ->name('users.create');

Route::post('/users', [UserController::class, 'store'])
    ->name('users.store');

Route::get('/users/{user}/edit', [UserController::class, 'edit'])
    ->name('users.edit');

Route::put('/users/{user}', [UserController::class, 'update'])
    ->name('users.update');

Route::delete('/users/{user}', [UserController::class, 'destroy'])
    ->name('users.destroy');

// Blogs
Route::get('/blogs', [BlogController::class, 'index'])
    ->name('blogs.index');

Route::get('/blogs/create', [BlogController::class, 'create'])
    ->name('blogs.create');

Route::post('/blogs', [BlogController::class, 'store'])
    ->name('blogs.store');

// Show edit blog form
Route::get('/blogs/{blog}/edit', [BlogController::class, 'edit'])
    ->name('blogs.edit');

// Update blog
Route::put('/blogs/{blog}', [BlogController::class, 'update'])
    ->name('blogs.update');

Route::get('/blogs/{blog}', [BlogController::class, 'show'])
    ->name('blogs.show');


// Add comment
Route::post('/blogs/{blog}/comments', [BlogController::class, 'storeComment'])
    ->name('comments.store');

// Delete comment
Route::delete('/blogs/{blog}/comments/{comment}', [BlogController::class, 'destroyComment'])
    ->name('comments.destroy');

// Move blog to Trash
Route::delete('/blogs/{blog}', [BlogController::class, 'destroy'])
    ->name('blogs.destroy');

// Trash
Route::get('/trash', [TrashController::class, 'index'])
    ->name('trash.index');

Route::patch('/trash/users/{id}/restore', [TrashController::class, 'restoreUser'])
    ->name('trash.users.restore');

Route::delete('/trash/users/{id}', [TrashController::class, 'forceDeleteUser'])
    ->name('trash.users.delete');

Route::patch('/trash/blogs/{id}/restore', [TrashController::class, 'restoreBlog'])
    ->name('trash.blogs.restore');

Route::delete('/trash/blogs/{id}', [TrashController::class, 'forceDeleteBlog'])
    ->name('trash.blogs.delete');