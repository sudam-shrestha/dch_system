<?php

use App\Http\Controllers\frontend\PageController;
use App\Http\Controllers\frontend\ReserveController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// frontend routes
Route::get('/', [PageController::class, 'home'])->name('homepage');



//Reservation

Route::get('/reservation', [ReserveController::class, 'book'])->name('reserve');