<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/authors/insert/{name}', [AuthorController::class, 'insert']);
Route::get('/authors', [AuthorController::class, 'index']);

Route::get('/books/insert/{title}/{price}/{image}/{release_date}/{author_id}', [BookController::class, 'insert']);
Route::get('/books', [BookController::class, 'index']);
