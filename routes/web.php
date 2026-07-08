<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pagina-segreta', function () {
    return view('secret');
})->middleware('auth');
 
//Non dovete creare nessuna rotta!