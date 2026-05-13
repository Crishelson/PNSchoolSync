<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login-page');
});

Route::middleware(['auth'])->prefix('app')->group(function () {

    Route::view('/dashboard', 'app.dashboard')
        ->name('dashboard');

    Route::view('/comunicados', 'modules.communicados.index')
        ->middleware('role:student')
        ->name('modules.communicados');

});
