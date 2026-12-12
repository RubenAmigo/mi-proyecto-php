<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'landing.home')-> name('index');
Route::view('/about', 'landing.about')-> name('about');

Route::view('/', 'home')-> name('home');
Route::view('/about', 'about')-> name('about');
Route::view('/contact', 'contact')-> name('contact');