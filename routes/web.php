<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AmenityController;

Route::get('/', function () {
    return view('website.home');
});


Route::get('/amenities/{slug}', [AmenityController::class, 'show'])->name('amenities.show');