<?php

use Illuminate\Foundation\Console\PackageDiscoverCommand;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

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
// Route::get('/home', [HomeController::class, 'index']);

//cc
Route::get('/home', [HomeController::class, 'index'])->name('home'); // Show all packages
Route::get('/search', [HomeController::class, 'search'])->name('packages.search');
Route::get('/packages/{id}', [PackageController::class, 'show'])->name('packages.show');
Route::post('/bookings', [PackageController::class, 'book'])
    //  ->middleware('auth')            
    ->name('bookings.store');


// Route::get('/admin/home', [AdminController::class, 'index'])->name('admin');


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


Route::get('/admin/userInfo', [UserController::class, 'showAllUsers']);
//Route::get('/package-bookings/{package_id}', [AdminController::class, 'showPackageBookings'])->name('package.bookings');
//Route::get('/package-bookings', [PackageController::class, 'showBookings'])->name('package.bookings');
//Route::get('/package-bookings/{{package_id}}', [BookingController::class,'showPackageBookings'])->name('package.bookings');
//Route::get('/package-bookings/{{ $package->id }}', [BookingController::class,'showPackageBookings']);

Route::get('/package/create', [PackageController::class, 'showCreateForm'])->name('packages.createForm');
Route::post('/package/create', [PackageController::class, 'create'])->name('packages.create');
Route::get('/package-bookings/{package_id}', [BookingController::class, 'showPackageBookings'])->name('package.bookings');
Route::get('/package/update/{id}', [PackageController::class, 'showUpdateForm'])->name('packages.updateForm');
Route::post('/package/update/{id}', [PackageController::class, 'update'])->name('packages.update');
Route::get('/package/inactive/{id}', [PackageController::class, 'inactive'])->name('packages.inactive');
Route::get('/package/delete/{id}', [PackageController::class, 'destroy'])->name('packages.delete');

Route::get('/booking/{userId}', [BookingController::class, 'showBooking']);

//Login and Register routes
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

//admin homepage route
// Route::get('/admin/home', function () {
//     return view('admin/home');
// })->middleware('auth');

Route::get('/admin/home', [AdminController::class, 'index'])
    ->middleware('auth')
    ->name('admin');
