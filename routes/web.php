<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::view('/','index');
Route::view('/room','rooms')->name('rooms');
Route::view('/suite','rooms-suite')->name('rooms-suite');
Route::view('/details','rooms-details')->name('rooms-details');
Route::view('/contact','contact')->name('contact');
Route::view('/news','news-grid')->name('news-grid');
Route::view('/news_details','news-details')->name('news-details');
Route::view('/about','about')->name('about');
Route::view('/faq','faq')->name('faq');
Route::view('/service','service-list')->name('service-list');
Route::view('/pricing','pricing')->name('pricing');
// Route::view('/login','login')->name('login');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard')->middleware();
