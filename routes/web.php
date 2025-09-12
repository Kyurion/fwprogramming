<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/h', function () {
    return ('Hello ges');
});

Route::get('/nama', function () {
    return ('Eka Fauzi');
});
