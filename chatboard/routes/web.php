<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

// Default Breeze routes
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [PostController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile routes from Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Posts routes
    Route::resource('posts', PostController::class)->except(['index']);

    // Comments routes (nested under posts)
    Route::post('posts/{post}/comments', [CommentController::class, 'store'])->name('posts.comments.store');

    // Tags route
    Route::get('/tags/{tag:slug}', [TagController::class, 'show'])->name('tags.show');
});

require __DIR__.'/auth.php';