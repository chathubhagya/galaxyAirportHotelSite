<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.index');
})->name('index');

Route::get('/rooms', function () {
    return view('pages.rooms');
})->name('rooms');

Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/menus', function () {
    return view('pages.menus');
})->name('menus');

Route::get('/offers', function () {
    return view('pages.offers');
})->name('offers');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

