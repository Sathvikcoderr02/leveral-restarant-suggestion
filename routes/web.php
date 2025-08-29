<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RestaurantController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group.
|
*/

// Homepage - Show search form
Route::get('/', [RestaurantController::class, 'index'])->name('restaurants.index');

// Handle search form submission
Route::post('/restaurants/search', [RestaurantController::class, 'search'])->name('restaurants.search');
