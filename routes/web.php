<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about', ['name' => 'Altaf']);
});

Route::get('/forms', function () {
    return view('forms', ['name' => 'Altaf']);
});

Route::get('/tables', function () {
    return view('tables', ['name' => 'Altaf']);
});


