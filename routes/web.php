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

Route::get('/clear-cache', function () {
  Artisan::call('config:clear');
  Artisan::call('config:cache');
  return 'Done';
});

// Index
Route::get('/', [Controllers\HomeController::class, 'index'])->name('home');
Route::get('/profile', [Controllers\HomeController::class, 'profile'])->name('profile');
Route::post('/profile/update', [Controllers\HomeController::class, 'updateProfile'])->name('update.profile');

// Shop
Route::group(['prefix' => 'shop'] , function() {
    Route::get('/', [Controllers\Shop\IndexController::class, 'index'])->name('shop');
    Route::get('/product_details/{id}', [Controllers\Shop\IndexController::class, 'productDetails']);
    Route::get('/orders', [Controllers\Shop\IndexController::class, 'showOrders'])->name('show.orders')->middleware('auth');
    Route::get('/orders/{id}', [Controllers\Shop\IndexController::class, 'showOrder'])->name('show.order')->middleware('auth');
    // Route::get('search', [Controllers\Shop\IndexController::class, 'search'])->name('search');

    // Product
    Route::group(['prefix' => 'product'] , function(){
      Route::get('/p/{id}', [Controllers\Shop\ProductController::class, 'product'])->name('view.product');
      Route::post('/addToCart', [Controllers\Shop\ProductController::class, 'addToCart'])->name('addToCart.product')->middleware('auth');
    });

    // Cart
    Route::group(['prefix' => 'cart', 'middleware' => 'auth'] , function(){
      Route::post('/add', [Controllers\Shop\IndexController::class, 'addToCart'])->name('add.cart');
      Route::get('/remove/{id}', [Controllers\Shop\IndexController::class, 'removeFromCart'])->name('remove.cart');
      Route::get('/update', [Controllers\Shop\IndexController::class, 'updateCart'])->name('update.cart');
    });

    // Order
    Route::group(['prefix' => 'order', 'middleware' => 'auth'] , function(){
      Route::get('/', [Controllers\Shop\IndexController::class, 'order'])->name('order');
      Route::post('/save', [Controllers\Shop\IndexController::class, 'saveOrder'])->name('save.order');
      Route::get('/callback', [Controllers\Shop\IndexController::class, 'callBack'])->name('callback');
      Route::get('/zarin/callback', [Controllers\Shop\IndexController::class, 'zarinCallBack'])->name('zarin.callback');
    });
});

// Admin panel
Route::group(['prefix' => 'admin'] , function(){
  // Login
  Route::get('login', [Controllers\Admin\Auth\LoginController::class, 'showLoginForm'])->name('admin.login');
  Route::post('login', [Controllers\Admin\Auth\LoginController::class, 'login']);
  Route::get('logout', [Controllers\Admin\Auth\LoginController::class, 'logout'])->name('admin_logout');

  // Dashboard
  Route::get('/', [Controllers\Admin\IndexController::class, 'index'])->name('admin')->middleware('admin');

  // Products
  Route::group(['prefix' => 'products', 'middleware' => 'admin'] , function(){
    Route::get('/', [Controllers\Admin\ProductsController::class, 'index'])->name('products');
    Route::get('add', [Controllers\Admin\ProductsController::class, 'add'])->name('add.product');
    Route::post('save', [Controllers\Admin\ProductsController::class, 'save'])->name('save.product');
    Route::get('edit/{id}', [Controllers\Admin\ProductsController::class, 'edit'])->name('edit.product');
    Route::post('edit/{id}/save', [Controllers\Admin\ProductsController::class, 'saveEdit'])->name('save.edit.product');
    Route::get('delete/{id}', [Controllers\Admin\ProductsController::class, 'delete'])->name('delete.product');
  });

  // Categories
  Route::group(['prefix' => 'categories', 'middleware' => 'admin'] , function(){
    Route::get('/', [Controllers\Admin\ProductsController::class, 'cindex'])->name('categories');
    Route::get('add', [Controllers\Admin\ProductsController::class, 'cadd'])->name('add.category');
    Route::post('save', [Controllers\Admin\ProductsController::class, 'csave'])->name('save.category');
    Route::get('edit/{id}', [Controllers\Admin\ProductsController::class, 'cedit'])->name('edit.category');
    Route::post('edit/{id}/save', [Controllers\Admin\ProductsController::class, 'csaveEdit'])->name('save.edit.category');
    Route::get('delete/{id}', [Controllers\Admin\ProductsController::class, 'cdelete'])->name('delete.category');
  });

  // Options
  Route::group(['prefix' => 'options', 'middleware' => 'admin'] , function(){
    Route::get('/', [Controllers\Admin\ProductsController::class, 'oindex'])->name('options');
    Route::get('add', [Controllers\Admin\ProductsController::class, 'oadd'])->name('add.option');
    Route::post('save', [Controllers\Admin\ProductsController::class, 'osave'])->name('save.option');
    Route::get('edit/{id}', [Controllers\Admin\ProductsController::class, 'oedit'])->name('edit.option');
    Route::post('edit/{id}/save', [Controllers\Admin\ProductsController::class, 'osaveEdit'])->name('save.edit.option');
    Route::get('delete/{id}', [Controllers\Admin\ProductsController::class, 'odelete'])->name('delete.option');
  });

  // Users
  Route::group(['prefix' => 'users', 'middleware' => 'admin'] , function(){
    Route::get('/', [Controllers\Admin\UsersController::class, 'index'])->name('users');
    Route::get('edit/{id}', [Controllers\Admin\UsersController::class, 'edit'])->name('edit.user');
    Route::post('edit/{id}/save', [Controllers\Admin\UsersController::class, 'saveEdit'])->name('save.edit.user');
    Route::get('ban-uban/{id}', [Controllers\Admin\UsersController::class, 'banUnban'])->name('banUnban.user');
  });

  // Orders
  Route::group(['prefix' => 'orders', 'middleware' => 'admin'] , function(){
    Route::get('/', [Controllers\Admin\OrdersController::class, 'index'])->name('orders');
    Route::get('/d/{id}', [Controllers\Admin\OrdersController::class, 'show'])->name('admin.show.order');
    Route::post('/r/{id}-{status}', [Controllers\Admin\OrdersController::class, 'orderResponse'])->name('admin.order.response');
  });

});
