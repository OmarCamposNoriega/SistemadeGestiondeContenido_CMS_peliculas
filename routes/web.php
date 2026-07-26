<?php

use App\Http\Controllers\MovieController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

// Portal público
Route::get('/', [MovieController::class, 'index'])->name('home');
Route::get('/peliculas/{movie}', [MovieController::class, 'show'])->name('movies.show');

// Usuario autenticado
Route::middleware('auth')->group(function () {
    Route::post('/peliculas/{movie}/resena', [ReviewController::class, 'store'])->name('reviews.store');

    Route::get('/dashboard', function () {
        return redirect()->route('home');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\AdminMovieController::class, 'index'])->name('dashboard');
    Route::get('/peliculas/create', [\App\Http\Controllers\Admin\AdminMovieController::class, 'create'])->name('movies.create');
    Route::post('/peliculas', [\App\Http\Controllers\Admin\AdminMovieController::class, 'store'])->name('movies.store');
    Route::get('/peliculas/{movie}/edit', [\App\Http\Controllers\Admin\AdminMovieController::class, 'edit'])->name('movies.edit');
    Route::put('/peliculas/{movie}', [\App\Http\Controllers\Admin\AdminMovieController::class, 'update'])->name('movies.update');
    Route::delete('/peliculas/{movie}', [\App\Http\Controllers\Admin\AdminMovieController::class, 'destroy'])->name('movies.destroy');
    Route::patch('/peliculas/{movie}/restore', [\App\Http\Controllers\Admin\AdminMovieController::class, 'restore'])->name('movies.restore');
});

require __DIR__.'/auth.php';
