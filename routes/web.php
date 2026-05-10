<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login-page');
});

Route::get('/app/dashboard', function () {
    return view('app.dashboard');
})->middleware('auth');
