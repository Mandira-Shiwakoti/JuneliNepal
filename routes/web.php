<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\ContactController;




// Authentication Routes (with registration disabled)
Auth::routes(['register' => false]);

// Public Route
Route::get('/', function () {
    return view('frontend.index');
});

// Admin Routes Group
Route::prefix('/admin-home')->middleware(['auth', 'admin'])->group(function () {
    // Admin Dashboard
    Route::get('/', function () {
         return view('admin.home');
    });

   
    // Master Admin Only Routes
    Route::middleware('master_admin')->group(function () {
        Route::get('/users',[ UserController::class,'index'])->name('users.manage');
        Route::get('/users/create',[ UserController::class,'create'])->name('users.create');
        Route::post('/users/create',[ UserController::class,'store'])->name('users.store');
        Route::get('/users/create/{user}',[ UserController::class,'edit'])->name('users.edit');
        Route::put('/users/create/{user}',[ UserController::class,'update'])->name('users.update');
        Route::get('/users/delete/{user}',[ UserController::class,'destroy'])->name('users.destroy');
         
        // Profile Routes
        Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::post('profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('site-settings',[SiteController::class,'index'])->name('site.manage');
        Route::post('site-store',[SiteController::class,'store'])->name('site.store');
        Route::get('site-edit/{id}',[SiteController::class,'edit'])->name('site.edit');
        Route::post('site-update/{id}',[SiteController::class,'update'])->name('site.update');
        Route::post('site-delete/{id}',[SiteController::class,'destroy'])->name('site.delete');

        


    });

    // Photo Gallery Routes
    Route::prefix('/photo-gallery')->group(function () {
        Route::get('/', [PhotoController::class, 'index'])->name('photos.index');
        Route::get('/album', [PhotoController::class, 'add'])->name('albums.create');
        Route::get('/album-store', [PhotoController::class, 'storepage'])->name('albums.storepage');
        Route::post('/album-store', [PhotoController::class, 'store'])->name('albums.store');
        Route::post('/album-store/{id}', [PhotoController::class, 'delete'])->name('albums.delete');
        Route::get('/album/show/{album}', [PhotoController::class, 'showPhotos'])->name('albums.photos.show');
        Route::post('/album/show/{album}', [PhotoController::class, 'storePhotos'])->name('albums.photos.store');
        Route::post('/album/{album}/photo/{photo}/delete', [PhotoController::class, 'deletePhotos'])->name('albums.photos.delete');
        Route::post('/album/{album}/photo/{photo}', [PhotoController::class, 'updatePhotos'])->name('albums.photos.update');
        Route::get('/album/{id}/slide',[PhotoController::class,'slide']) ->name('albums.slide');
        
        // Category Routes
        Route::get('/category-edit/{id}', [PhotoController::class, 'editCategory'])->name('categories.edit');
        Route::post('/category-update/{id}', [PhotoController::class, 'updateCategory'])->name('categories.update');
        Route::post('/category-delete/{id}', [PhotoController::class, 'deleteCategory'])->name('categories.delete');
        Route::get('/view-Gallery/{id}', [PhotoController::class, 'viewGallery'])->name('galleries.view');
        
        // Album Edit Routes
        Route::get('/album-edit/{id}', [PhotoController::class, 'album_edit'])->name('albums.edit');
        Route::post('/album-edit/{id}', [PhotoController::class, 'update'])->name('albums.update');
    });

    // Post Routes
    Route::get('/post', [PostController::class, 'viewPost'])->name('admin.post');
    Route::post('/store', [PostController::class, 'storePost'])->name('posts.store');
    Route::get('/post/{id}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/post/{id}', [PostController::class, 'update'])->name('posts.update');
    Route::post('/post/{id}', [PostController::class, 'destroy'])->name('posts.destroy');

    // Video Gallery Routes
    Route::prefix('/video-gallery')->group(function () {
        Route::get('/', [VideoController::class, 'index'])->name('videos.index');
        Route::get('/video-add', [VideoController::class, 'add'])->name('videos.add');
        Route::post('/video-add', [VideoController::class, 'store'])->name('videos.store');
        Route::get('/video-edit/{id}', [VideoController::class, 'edit'])->name('videos.edit');
        Route::post('/video-edit/{id}', [VideoController::class, 'update'])->name('videos.update');
        Route::post('/video-delete/{id}', [VideoController::class, 'delete'])->name('videos.delete');
    });

    // Miscellaneous Admin Routes
    // this is the route for the aboutus page 
    Route::get('/aboutus', [AdminController::class, 'about']);
    Route::post('/aboutus/store',[AdminController::class,'aboutStore']);
    Route::post('/aboutus/update/{id}',[AdminController::class,'aboutUpdate']);
    Route::post('/aboutus/delete/{id}',[AdminController::class,'aboutDestroy']);
    
   

    //  this is the route for the welcome page 
    Route::get('/welcome', [AdminController::class, 'welcome']);
    Route::post('/welcome/store',[AdminController::class,'welcomeStore']);
    Route::post('/welcome/update/{id}',[AdminController::class,'welcomeUpdate']);
    Route::post('/welcome/delete/{id}',[AdminController::class,'welcomeDestroy']);




    // other routes 
    Route::get('/settings/user-settings', [AdminController::class, 'useradd']);
    Route::get('/our-team',[AdminController::class,'TeamPage']);
    Route::post('/our-team/store',[AdminController::class,'Store'])->name('team.store');
    Route::get('/our-team/{id}/edit',[AdminController::class,'Edit'])->name('team.edit');
    Route::post('/our-team/{id}/delete',[AdminController::class,'delete'])->name('team.destroy');
    Route::post('/our-team/update/{id}',[AdminController::class,'update'])->name('team.update');
    Route::get('/important-link',[LinkController::class,'index']);
    Route::post('/important-link/add',[LinkController::class,'store'])->name('links.store');
    Route::post('/important-link/{id}/update',[LinkController::class,'update'])->name('links.update');
    Route::post('/important-link/delete/{id}',[LinkController::class,'destroy'])->name('links.destroy');
    Route::post('/important-link/edit/{id}',[LinkController::class,'edit'])->name('links.edit');



    
    // Category Routes (outside photo-gallery)
    Route::get('/category', [AdminController::class, 'category']);
    Route::post('/category', [AdminController::class, 'addCategory'])->name('categories.store');
    Route::post('/category/{id}', [AdminController::class, 'destroy'])->name('categories.destroy');
});

// Home Route (keep this at bottom if needed for legacy reasons)
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// homePage Route 
Route::get('/about',[FrontController::class,'about'])->name('about');
Route::get('/causes',[FrontController::class,'causes'])->name('causes');
Route::get('/news',[FrontController::class,'news'])->name('news');
Route::get('/contact',[FrontController::class,'contact'])->name('contact');
Route::get('/team',[FrontController::class,'team'])->name('team');
Route::get('/contact-email', [ContactController::class, 'send'])->name('contact.send');
// Route::get('/test-email', function() {
//     try {
//         Mail::raw('Test email from the route', function($message) {
//             $message->to('mandeerashiwakoti455@gmail.com')->subject('Test');
//         });
//         return 'Email sent successfully';
//     } catch (\Exception $e) {
//         return 'Error: '.$e->getMessage();
//     }
// })->name('contact.send');
