<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthenticatedSessionController; // Add this import


Route::get('/', function () {
    return view('frontend.home');
});

Route::get('/admin-home',function(){
    return view('admin.home');
});

Route::get('/admin-home/photo-gallery',function(){
    return view('admin.photoGallery');
});




