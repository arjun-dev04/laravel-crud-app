<?php

use App\Http\Controllers\UserController;

Route::resource('users', UserController::class);
Route::get('/', function () {
    return view('users.create');
});