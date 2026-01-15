<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SignupController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/signin', [LoginController::class, 'index'])->name('signin');

Route::get('/signup', [SignupController::class, 'index']);
Route::post('/signup', [SignupController::class, 'signup'])->name('signup');


// Admin Dashboard Route
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
