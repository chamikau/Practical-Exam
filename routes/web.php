<?php

use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return redirect('/dashboard');
});

Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
});

Route::get('/dashboard', function () {
    return view('dashboard');
});

