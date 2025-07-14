<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\PostController;


// disable the public registration 
Auth::routes(['register'=>false]);


 
Route::get('/', function () {
    return view('frontend.home');
});

Route::get('/admin-home',function(){
    return view('admin.home');
});

Route::get('/admin-home/photo-gallery',[PhotoController::class,'index'])->name('photos.index');

Route::prefix('/admin-home/photo-gallery')->group(function () {
    Route::get('/album', [PhotoController::class, 'add'])->name('albums.create');
    Route::get('/album-store', [PhotoController::class, 'storepage'])->name('albums.storepage');
    Route::post('/album-store', [PhotoController::class, 'store'])->name('albums.store');
    Route::post('/album-store/{id}', [PhotoController::class, 'delete'])->name('albums.delete');
    Route::get('/album/show/{album}', [PhotoController::class, 'showPhotos'])->name('albums.photos.show');
    Route::post('/album/show/{album}', [PhotoController::class, 'storePhotos'])->name('albums.photos.store');
    Route::post('/album/{album}/photo/{photo}/delete', [PhotoController::class, 'deletePhotos'])->name('albums.photos.delete');
    Route::post('/album/{album}/photo/{photo}', [PhotoController::class, 'updatePhotos'])->name('albums.photos.update');




    





    //   this is the controller for  the category section 
    Route::get('/category-edit/{id}',[PhotoController::class,'editCategory'])->name('categories.edit');
    Route::post('/category-update/{id}',[PhotoController::class,'updateCategory'])->name('categories.update');
    Route::post('/category-delete/{id}',[PhotoController::class,'deleteCategory'])->name('categories.delete');
    Route::get('/view-Gallery/{id}',[PhotoController::class,'viewGallery'])->name('galleries.view');



    Route::get('/album-edit/{id}',[PhotoController::class,'album_edit'])->name('albums.edit');
    Route::post('/album-edit/{id}',[PhotoController::class,'update'])->name('albums.update');

    // Route::post('/photo-update/{photo}',[PhotoController::class,'update'])->name('photos.update');

    
    
    // Add other photo-related routes here
});
    // this is the route for the post component in the sidebar 

Route::get('/admin-home/post',[PostController::class,'viewPost'])->name('admin.post');
Route::post('/admin-home/store',[PostController::class,'storePost'])->name('posts.store');

// Edit routes
Route::get('/post/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
Route::put('/post/{post}', [PostController::class, 'update'])->name('posts.update');

// Delete route
Route::delete('/post/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

Route::get('/admin-home/video-gallery',[VideoController::class,'index'])->name('videos.index');


Route::prefix('/admin-home/video-gallery')->group(function () {
    Route::get('/video-add', [VideoController::class, 'add'])->name('videos.index');
    Route::post('/video-add',[VideoController::class,'store'])->name('videos.store');
    Route::get('/video-edit/{id}',[VideoController::class,'edit'])->name('videos.edit');
    Route::post('/video-edit/{id}',[VideoController::class,'update'])->name('videos.update');
    Route::post('/video-delete/{id}',[VideoController::class,'delete'])->name('videos.delete');
    
});

Route::get('/admin-home/aboutus',[AdminController::class,'about']);
Route::get('/admin-home/welcome',[AdminController::class,'welcome']);

Route::get('/admin-home/settings/user-settings',[AdminController::class,'useradd']);

Route::get('/admin-home/category',[AdminController::class,'category']);
Route::post('/admin-home/category',[AdminController::class,'addCategory'])->name('categories.store');
Route::post('/admin-home/category/{id}',[AdminController::class,'destroy'])->name('categories.destroy');













Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
