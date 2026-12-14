<?php

use App\Http\Controllers\SpaceshipAttackController;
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

Route::get('/', SpaceshipAttackController::class)->name('home');
Route::post('/', [SpaceshipAttackController::class, 'flush'])->name('scoreboard.flush');
Route::post('/spaceship', [SpaceshipAttackController::class, 'move'])->name('spaceship.move');
Route::view('/gallery', 'simple', ['title' => 'Gallery'])->name('gallery');
Route::view('/contact', 'simple', ['title' => 'Contact'])->name('contact');
