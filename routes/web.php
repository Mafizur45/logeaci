<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HouseRentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\ProfileController;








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

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


// HouseRentController
Route::get('/house/rent', [HouseRentController::class, 'rent'])->name('house.rent');
Route::get('/houses/create', [HouseRentController::class, 'create'])->name('house.create');
Route::post('/houses', [HouseRentController::class, 'store'])->name('house.store');
Route::get('/houses/{id}', [HouseRentController::class, 'show'])->name('house.view');


// ProductController
Route::get('/products/shop', [ProductController::class, 'shop'])->name('product.shop');
Route::get('/products/about', [ProductController::class, 'about'])->name('product.about');
Route::get('/products/contact', [ProductController::class, 'contact'])->name('product.contact');
Route::get('/products/index', [ProductController::class, 'index'])->name('product.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('product.create');
Route::post('/products/store', [ProductController::class, 'store'])->name('product.store');
Route::get('/products/edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
Route::put('/products/update/{id}', [ProductController::class, 'update'])->name('product.update');
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('product.destroy');


Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
Route::get('profile/home', [ProfileController::class, 'home'])->name('profile.home');







// cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');
Route::get('/cart/show', [CartController::class, 'show'])->name('cart.show');
Route::get('/cart/view/{id}', [CartController::class, 'view'])->name('cart.view');






Route::post('/order/store', [OrderController::class, 'store'])->name('order.store');
Route::get('/orders/show/{id}', [OrderController::class, 'show'])->name('order.show');


Route::get('/welcome', [WelcomeController::class, 'home'])->name('welcome.home');
