<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('users', UserController::class);
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::resource('posts', App\Http\Controllers\PostController::class)->middleware('auth');
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    $myPosts = \App\Models\Post::where('user_id', auth()->id())->latest()->get();
    $allPosts = \App\Models\Post::with('user')->latest()->get();
    return view('dashboard', compact('myPosts', 'allPosts'));
})->middleware(['auth'])->name('dashboard');