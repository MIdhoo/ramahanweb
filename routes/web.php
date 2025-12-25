<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| LANDING
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard.index');
})->name('dashboard');

/*
|--------------------------------------------------------------------------
| JOURNALS (FRONTEND)
|--------------------------------------------------------------------------
*/
Route::get('/journals/create', function () {
    return view('journals.create');
})->name('journals.create');

Route::get('/journals/{uuid}/edit', function ($uuid) {
    return view('journals.edit', compact('uuid'));
})->name('journals.edit');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');
