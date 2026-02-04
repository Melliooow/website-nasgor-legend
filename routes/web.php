<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/products', function () {
    return view('products');
});

Route::get('/news', function () {
    return view('news');
});

Route::get('/programs', function () {
    return view('programs');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});
