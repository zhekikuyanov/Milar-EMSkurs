<?php

use Illuminate\Support\Facades\Route;

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/orders', function () {
    return view('orders');
})->name('orders');

Route::get('/operations', function () {
    return view('operations');
})->name('operations');

Route::get('/quality', function () {
    return view('quality');
})->name('quality');
