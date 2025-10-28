<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/cv',function(){
    return view('cv');
});

Route::get('/gallery',function(){
    return view('gallery');
});