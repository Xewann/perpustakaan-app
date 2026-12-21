<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BookController;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('books', BookController::class)->except('show');
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('members', MemberController::class)->except('show');
});


require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
