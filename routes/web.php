<?php

use App\Http\Controllers\frontend\PageController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// frontend routes
Route::get('/', [PageController::class, 'home'])->name('homepage');
