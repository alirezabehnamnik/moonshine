<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers;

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

Auth::routes();

// Index
Route::get('/', [Controllers\HomeController::class, 'index'])->name('home');

Route::group(['prefix' => 'shop'] , function() {
    Route::get('/', [Controllers\Shop\IndexController::class, 'index'])->name('shop');
    Route::post('search', [Controllers\Shop\IndexController::class, 'search'])->name('search');
});
