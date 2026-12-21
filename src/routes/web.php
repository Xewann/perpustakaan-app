<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:admin'])->get('/uji-admin', fn () => 'Halo admin');
Route::middleware(['auth', 'role:admin,petugas'])->get('/uji-semua', fn () => 'Halo petugas atau admin');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
