<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class , "index"])->name("home");


Route::middleware('auth')->group(function () {
    Route::get('/posts/create', [PostController::class, 'addPost'])->name('newpost');
    Route::post('/posts',       [PostController::class, 'store'])->name('posts.store');

    Route::post("/posts/{post}/like", [LikeController::class , "toggle"])->name("toggleLike");
    Route::get("/posts/liked-posts" , [LikeController::class , "likedPost"])->name("likedPost");
});

Route::get("/register", [UserController::class , "registerForm"])->name("registerForm");
Route::post("/register", [UserController::class , "register"])->name("registerUser");

Route::get("/login" , [UserController::class , "loginForm"])->name("login");
Route::post("/login" , [UserController::class , "login"])->name("loginUser");

Route::post("/logout" , [UserController::class , "logout"])->name("logoutUser");

