<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return "About";
});

Route::get('/admin/{user?}', function ($user="Guest") {
    return "Admin $user";
});

Route::get('/user/{name?}', function ($name="Guest") {
    return (redirect()->route('admin', $name));
});
