<?php

use App\Http\Controllers\Site\ProfileController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\ProductController;
use App\Http\Controllers\Site\ReviewController;
use App\Http\Controllers\Site\CategoryController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
require __DIR__ . '/auth.php';

// Route::get('/', function () {
//     if (Auth::user()->role === 'admin') {
//         return view('admin.dashboard');
//     } else {
//         return view('site.home');
//     }
// })->middleware(['auth'])->name('dashboard');
Route::get('/', [HomeController::class, 'home'])->name('home');
//profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('dashboard');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // products
    Route::get('/products', [ProductController::class, 'products'])->name('products');
    // productDetails
    Route::get('/productDetails/{id}', [ProductController::class, 'productDetails'])->name('ProductDetails');
    Route::post('/addReview/{productid}', [ReviewController::class, 'addReview'])->name('addReview');



    Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');

});