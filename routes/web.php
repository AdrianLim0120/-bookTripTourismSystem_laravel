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
use App\Http\Controllers\ContactUsController;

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
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');

//siao siao
Route::get('/about', function () {
    if (Auth::check() && Auth::user()->is_admin) {
        abort(403, 'Admins are not allowed to access this page.');
    }
    return view('aboutUs');
})->name('about');
Route::get('/contact', [ContactUsController::class, 'index'])->name('contact.index');
Route::post('/contact/submit', [ContactUsController::class, 'store'])->name('contact.submit');

//profile route
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [UserController::class, 'profile'])
        ->name('profile');
    Route::get('account/profile/update/{id}', [UserController::class, 'showUpdateForm'])->name('account.profile.updateForm');
    Route::put('account/profile/update/{id}', [UserController::class, 'update'])->name('account.profile.update');
});



//hito
Route::get('/admin/userInfo', [UserController::class, 'showAllUsers']);
Route::get('/admin/booking/{userId}', [BookingController::class, 'showBooking']);
Route::get('/admin/createAdmin', [AdminController::class, 'showAdminForm'])->name('admin.createAdminForm');
Route::post('/admin/createAdmin', [AdminController::class, 'createAdmin'])->name('admin.createAdmin');


// kh (for admin need to auth)
Route::get('/admin/home', [AdminController::class, 'index'])
    ->middleware('auth')
    ->name('admin');
Route::get('admin/packages/create', [PackageController::class, 'showCreateForm'])->name('packages.createForm');
Route::post('admin/packages/create', [PackageController::class, 'create'])->name('packages.create');
Route::get('admin/bookings/{package_id}', [BookingController::class, 'showPackageBookings'])->name('package.bookings');
Route::get('admin/packages/update/{id}', [PackageController::class, 'showUpdateForm'])->name('packages.updateForm');
Route::post('admin/packages/update/{id}', [PackageController::class, 'update'])->name('packages.update');
Route::get('admin/packages/inactive/{id}', [PackageController::class, 'inactive'])->name('packages.inactive');
Route::get('admin/packages/delete/{id}', [PackageController::class, 'destroy'])->name('packages.delete');

Route::get('admin/profile/update/{id}', [AdminController::class, 'showUpdateForm'])->name('admin.profile.updateForm');
Route::put('admin/profile/update/{id}', [AdminController::class, 'update'])->name('admin.profile.update');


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


