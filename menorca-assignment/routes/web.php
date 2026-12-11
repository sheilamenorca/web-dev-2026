<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BlogController;

Route::get('/', function () {
    return view('welcome');
});

// Users Routes
Route::post('/users/add', [UserController::class, 'addUser'])->name('add');
Route::get('/users', [UserController::class, 'getAllUsers'])->name('user.list');


// Blogs Routes
Route::get('/blogs', [BlogController::class, 'getAllBlogs'])->name('blogs.list');
Route::post('/blogs/add', [BlogController::class, 'addBlog'])->name('blogs.add');
Route::get('/blogs/add', [BlogController::class, 'index'])->name('blogs.create');