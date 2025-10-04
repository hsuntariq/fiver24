<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// seller route
Route::prefix('/seller')->group(function(){
    // view routes
    Route::view('/overview','seller.pages.gig1');
});