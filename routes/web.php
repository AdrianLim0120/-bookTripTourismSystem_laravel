<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;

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

Route::get('/admin', [AdminController::class, 'index'])->name('admin');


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
//Route::get('/package-bookings/{package_id}', [AdminController::class, 'showPackageBookings'])->name('package.bookings');
//Route::get('/package-bookings', [PackageController::class, 'showBookings'])->name('package.bookings');
//Route::get('/package-bookings/{{package_id}}', [BookingController::class,'showPackageBookings'])->name('package.bookings');
//Route::get('/package-bookings/{{ $package->id }}', [BookingController::class,'showPackageBookings']);
Route::get('/package-bookings/{package_id}', [BookingController::class, 'showPackageBookings'])->name('package.bookings');
Route::get('/posts/update/{id}', [PackageController::class, 'showUpdateForm']);
Route::post('/posts/update/{id}', [PostController::class, 'update'])->name('posts.edit');



Route::get('/booking/{userId}', [BookingController::class, 'showBooking']);


