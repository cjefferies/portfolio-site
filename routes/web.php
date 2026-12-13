<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', HomeController::class)->name('home');
Route::post('/', [HomeController::class, 'flush'])->name('scoreboard.flush');
Route::post('/spaceship', [HomeController::class, 'move'])->name('spaceship.move');
Route::view('/gallery', 'simple', ['title' => 'Gallery'])->name('gallery');
Route::view('/contact', 'simple', ['title' => 'Contact'])->name('contact');
