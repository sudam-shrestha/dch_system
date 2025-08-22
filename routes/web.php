<?php

use App\Http\Controllers\frontend\DriverListController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Frontend\DriverLikeController;
use App\Http\Controllers\frontend\CarListController;
use App\Http\Controllers\frontend\MyDashboardController;
use App\Http\Controllers\frontend\PageController;
use App\Http\Controllers\frontend\ReserveController;
use App\Http\Controllers\frontend\SocialController;
use App\Http\Controllers\frontend\TwoFactorCodeController;
use App\Http\Controllers\Frontend\VehicleLikeController;
use App\Http\Controllers\ProfileController;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Route;

Route::get('/',[PageController::class,'home'])
->name('home');








require __DIR__.'/auth.php';

Route::get('/terms-conditions', [PageController::class, 'terms_conditions'])->name('terms');
Route::get('/privacy-policy', [PageController::class, 'privacy_policy'])->name('privacy-policy');
Route::get('/about-us',[PageController::class,'about_us'])->name('about-us');
Route::post('/register/step1', [RegisteredUserController::class, 'processStep1'])->name('register.step1');
Route::post('/register/complete', [RegisteredUserController::class, 'completeRegistration'])->name('register.complete');
Route::post('/register/verify-code', [TwoFactorCodeController::class, 'verifyCodeApi'])->name('register.verify.api');
Route::post('/register/verify-code/resend', [TwoFactorCodeController::class, 'resendApi'])->name('register.resend.api');
Route::get('/auth/google/redirect',[SocialController::class,'googleRedirect'])->name('google.login');
Route::get('/auth/google/callback',[SocialController::class,'googleCallback'])->name('google.callback');
Route::get('/auth/github/redirect',[SocialController::class,'githubRedirect'])->name('github.login');
Route::get('/auth/github/callback',[SocialController::class,'githubCallback'])->name('github.callback');
Route::get('/vehicle-details/{vehicle:slug}',[PageController::class,'vehicle_details'])->name('vehicle.details');
Route::post('/vehicle-booking/store',[ReserveController::class,'vehicle_booking_store'])->name('vehicle-booking.store');
Route::post('/driver-booking/store',[ReserveController::class,'driver_booking_store'])->name('driver-booking.store');
Route::get('driver-details/{driver:slug}',[PageController::class,'driver_details'])->name('driver.details');
Route::get('/my-dashboard',[MyDashboardController::class,'dashboard'])->name('my-dashboard.main');
Route::post('/my-bookings/car/{booking}/cancel', [MyDashboardController::class, 'cancelCarBooking'])->name('car-booking.cancel');
Route::post('/my-bookings/driver/{booking}/cancel', [MyDashboardController::class, 'cancelDriverBooking'])->name('driver-booking.cancel');
Route::post('/contact-us', [PageController::class, 'contact_us'])->name('contact-us');
Route::get('/dashboard/search', [MyDashboardController::class, 'search'])->name('dashboard.search');
Route::middleware('auth')->group(function () {
    Route::post('/vehicles/{vehicle}/like', [VehicleLikeController::class, 'toggleLike'])->name('vehicle.toggle-like');
    Route::post('/drivers/{driver}/like', [DriverLikeController::class, 'toggleLike'])->name('driver.toggle-like');
});
Route::get('/test-flash',function(){
    return view('test.flash');
});
Route::get('/reservation/{id?}', [ReserveController::class, 'book'])->name('reservation');
Route::post('/reservation/reserve', [ReserveController::class, 'reserve'])->name('reserve');
Route::get('/drivers', [DriverListController::class, 'index'])->name('drivers.index');
Route::get('/drivers/filter', [DriverListController::class, 'filter'])->name('drivers.filter');
Route::get('/drivers/sort', [DriverListController::class, 'sort'])->name('drivers.sort');
Route::get('/cars', [CarListController::class, 'index'])->name(('cars.index'));
Route::get('/cars/filter', [CarListController::class, 'filter'])->name('cars.filter');
Route::get('/cars/sort', [CarListController::class, 'sort'])->name('cars.sort');
