<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;

use Illuminate\Support\Facades\Route;

Route::get("/", [HomeController::class, 'index'])->name('home');


Route::get('/productos', [ProductController::class,'index'])->name('products.index');
Route::get('/productos{product}', [ProductController::class,'show'])->name('products.show');

Route::get('/registro', [AuthController::class, 'register'])->name('register');
Route::post('/registro', [AuthController::class, 'store'])->name('register.store');
