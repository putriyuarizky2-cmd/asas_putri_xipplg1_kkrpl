<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/', function () {
    return view('dataguru');
})->name('dataguru');

Route::get('/dataguru', function () {
    return view('dataguru');
})->name('dataguru');


