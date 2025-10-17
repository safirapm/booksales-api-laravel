<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Tanpa controller
// Route::get('/books', function () {
//     return view('books');
// });
