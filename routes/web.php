<?php

use App\Http\Controllers\{ProductController,CategoryController,CartController,OrderController,AuthController,AdminController,FavoriteController,ReviewController};
use Illuminate\Support\Facades\Route;
Route::get('/', fn () => redirect()->route('products.index'))->name('home');
Route::middleware('guest')->group(function () {
    Route::get('/login',[AuthController::class,'loginForm'])->name('login');
    Route::post('/login',[AuthController::class,'login'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/register',[AuthController::class,'registerForm'])->name('register');
    Route::post('/register',[AuthController::class,'register'])->middleware('throttle:5,1')->name('register.store');
});
Route::view('/a-propos','info.about')->name('about');
Route::view('/contact','info.contact')->name('contact');
Route::middleware('auth')->group(function () {
    Route::get('/favorites',[FavoriteController::class,'index'])->name('favorites.index');
    Route::post('/favorites/{product}',[FavoriteController::class,'store'])->name('favorites.store');
    Route::delete('/favorites/{product}',[FavoriteController::class,'destroy'])->name('favorites.destroy');
    Route::post('/products/{product}/reviews',[ReviewController::class,'store'])->name('reviews.store');
    Route::post('/logout',[AuthController::class,'logout'])->name('logout');
    Route::get('/cart',[CartController::class,'index'])->name('cart.index');
    Route::post('/cart/add',[CartController::class,'add'])->name('cart.add');
    Route::delete('/cart',[CartController::class,'clear'])->name('cart.clear');
    Route::patch('/cart/{item}',[CartController::class,'update'])->name('cart.update');
    Route::delete('/cart/{item}',[CartController::class,'remove'])->name('cart.remove');
    Route::get('/orders',[OrderController::class,'index'])->name('orders.index');
    Route::post('/orders',[OrderController::class,'store'])->name('orders.store');
    Route::get('/orders/{order}',[OrderController::class,'show'])->name('orders.show');
    Route::middleware('can:access-admin')->group(function () {
        Route::get('/admin',[AdminController::class,'index'])->name('admin.dashboard');
        Route::get('/admin/clients',[AdminController::class,'clients'])->name('admin.clients');
        Route::patch('/admin/orders/{order}',[AdminController::class,'update'])->name('admin.orders.update');
        Route::resource('products',ProductController::class)->except(['index','show']);
        Route::resource('categories',CategoryController::class)->except(['index','show']);
    });
});
Route::resource('products',ProductController::class)->only(['index','show']);
Route::resource('categories',CategoryController::class)->only(['index','show']);
Route::get('/categories/{category}/products',[ProductController::class,'byCategory'])->name('categories.products');
