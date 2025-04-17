<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//Testing
Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
// routes/web.php
Route::get('/home', [HomeController::class, 'index']);
Route::get('/home', [HomeController::class, 'show'])->name('home'); // Show all packages
Route::get('/search', [HomeController::class, 'search'])->name('packages.search');

Route::get('/about', function () {
    return view('aboutUs');
})->name('about');

Route::get('/contact', function () {
    return view('contactUs');
})->name('contact');

//profile route
Route::get('/profile', function () {
    return view('profile');
})->name('profile');

Route::get('/user', [UserController::class, 'showAllUsers']);


Route::get('/booking/{userId}', [BookingController::class, 'showBooking']);

