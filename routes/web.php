<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login',[AuthController::class,'loginForm'])->name('login.form');
    Route::post('/login',[AuthController::class,'login'])->name('login');
    Route::get('/register',[AuthController::class,'registerForm'])->name('register.form');
    Route::post('/register',[AuthController::class,'register'])->name('register');
});

Route::middleware('auth')->group(function(){
    Route::post('/logout',[AuthController::class,'logout'])->name('logout');
    Route::get('/', [UserController::class, 'index'])->name('home');
    Route::resource('students', StudentController::class);
    Route::resource('classrooms', ClassroomController::class);
    Route::get('/member/create', [ClassroomController::class, 'memberCreate'])->name('memberCreate');
    Route::post('/member/store', [ClassroomController::class, 'memberStore'])->name('memberStore');
});

