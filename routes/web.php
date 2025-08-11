<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/login', 'auth.login');

Route::view('/dashboard', 'dashboard');
Route::view('/products', 'products.index');
Route::view('/posts', 'posts.index');
