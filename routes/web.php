<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\AuthenticatedSessionController; // Add this import


Route::get('/', function () {
    return view('frontend.home');
});

Route::get('/admin-home',function(){
    return view('admin.home');
});

Route::get('/admin-home/photo-gallery',[PhotoController::class,'index']);

Route::prefix('admin-home/photo-gallery')->group(function () {
    Route::get('/photo-add', [PhotoController::class, 'add'])->name('photos.add');
    Route::post('/photo-add', [PhotoController::class, 'store'])->name('photos.store');
    
    // Add other photo-related routes here
});







