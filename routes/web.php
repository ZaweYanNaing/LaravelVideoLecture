<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ManagerController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/authors/insert/{name}', [AuthorController::class, 'insert']);
Route::get('/authors', [AuthorController::class, 'index']);

Route::get('/books/insert/{title}/{price}/{image}/{release_date}/{author_id}', [BookController::class, 'insert']);
Route::get('/books', [BookController::class, 'index']);

Route::get('/categories/insert/{category_name}', [CategoryController::class, 'insert']);
Route::get('/books/assign-category/{bookId}/{categoryId}', [BookController::class, 'setCategory']);


Route::get('/shops', [ShopController::class, 'index']);
Route::get('/shops/insert/{name}/{city}', [ShopController::class, 'insert']);
Route::get('/managers', [ManagerController::class, 'index']);
Route::get('/managers/insert/{name}/{email}/{phone}/{shop_id}', [ManagerController::class, 'insert']);

Route::get('/shops/update/{id}/{name}/{city}',[ShopController::class,'updateById']);
Route::get('/shops/insertUpdate',[ShopController::class,'insertUpdate']);



Route::get('/shops/delete', function(){
    return "AllDeleted";
});
