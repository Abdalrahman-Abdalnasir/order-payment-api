<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::view('/login', 'auth.login');
Route::view('/register', 'auth.register');
Route::view('/dashboard', 'dashboard.index');
