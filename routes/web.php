<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('frame');
})->name('frame');

Route::get('/dom', function () {
    return view('dom');
})->name('dom');
