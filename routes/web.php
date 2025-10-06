<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\View\View;

// Route::get('/', function () {
//     return view('welcome');
// });


// Auth
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('handleLogin');


Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('handleRegister');


Route::get("/product/detail/{id}", function () {
    return view("user/detailProduct");
});


// Admin 
Route::get('admin/products', function () {
    return view("admin.pages.product.products");
})->name("adminProduct");


// User
Route::get('/home', function () {
    return view("user.dashboard");
})->name("home");