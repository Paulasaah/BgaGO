<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/index', function () {
    return view('index');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    // Ruta del panel de usuario normal
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Ruta del panel de administrador
    Route::middleware('role:Administrador')->get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Ruta del panel de conductor
    Route::middleware('role:Conductor')->get('/conductor/dashboard', function () {
        return view('conductor.dashboard');
    })->name('conductor.dashboard');
});