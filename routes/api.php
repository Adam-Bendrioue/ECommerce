<?php

use App\Http\Controllers\Api\{AuthController,ProductController,ShoppingController};
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
Route::post('/register',[AuthController::class,'register'])->middleware('throttle:5,1');
Route::post('/login',[AuthController::class,'login'])->middleware('throttle:5,1');
Route::name('api.')->middleware('auth:sanctum')->group(function () {
    Route::get('/user',fn(Request $request)=>$request->user());
    Route::post('/logout',[AuthController::class,'logout']);
    Route::apiResource('products',ProductController::class);
    Route::get('/categories',fn()=>response()->json(Category::all()));
    Route::get('/categories/{category}/products',fn(Category $category)=>response()->json($category->products()->get()));
    Route::get('/cart',[ShoppingController::class,'cart']);
    Route::post('/cart/add',[ShoppingController::class,'add']);
    Route::patch('/cart/{item}',[ShoppingController::class,'update']);
    Route::delete('/cart/{item}',[ShoppingController::class,'remove']);
    Route::delete('/cart',[ShoppingController::class,'clear']);
    Route::get('/orders',[ShoppingController::class,'orders']);
    Route::post('/orders',[ShoppingController::class,'checkout']);
    Route::get('/orders/{order}',[ShoppingController::class,'order']);
});
