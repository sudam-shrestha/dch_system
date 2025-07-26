<?php

use App\Http\Controllers\frontend\DriverListController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\frontend\PageController;
use App\Http\Controllers\frontend\ReserveController;
use App\Http\Controllers\frontend\SocialController;
use App\Http\Controllers\frontend\TwoFactorCodeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/',[PageController::class,'home'])
->name('home');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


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
Route::get('/reservation/{id?}', [ReserveController::class, 'book'])->name('reservation');
Route::post('/reservation/reserve', [ReserveController::class, 'reserve'])->name('reserve');
Route::get('/drivers', [DriverListController::class, 'index'])->name('drivers.index');
Route::get('/drivers/filter', [DriverListController::class, 'filter'])->name('drivers.filter');