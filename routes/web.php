<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/projek', function () {
    return view('projek');
});

Route::get('/prestasi', function () {
    return view('prestasi');
});

