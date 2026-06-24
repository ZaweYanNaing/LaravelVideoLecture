<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Products\PlantController;
use App\Http\Controllers\ShopController;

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

Route::get('/products',[PlantController::class,'index']);
Route::get('/products/{type}',[PlantController::class,'getPlantsByType']);

Route:: get('/shop', [ShopController::class, 'index']);