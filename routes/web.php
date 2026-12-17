<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShopController;
use App\Http\Middleware\Auth;
use Illuminate\Support\Facades\Route;



// Route::get('' , function(){
//     return view('shop.pages.index');
// });

Route::get("" , [ShopController::class , 'index'])->name('shop.index');
Route::get("details/{id}" , [ShopController::class , 'product_details'])->name('shop.details');
Route::get('/wishlist', [ShopController::class, 'wishlist'])->name('wishlist.index');
Route::get("add_to_wishlist/{id}" , [ShopController::class , 'add_to_wishlist'])->name('shop.add_to_wishlist');
Route::delete('/wishlist/{product}', [ShopController::class, 'remove_from_wishlist'])->name('wishlist.destroy');
Route::get('/add_to_cart/{id}', [CartController::class, 'add'])->name('shop.add_to_cart');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/{product}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/cart/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{product}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get("contact" , [ShopController::class , 'contact'])->name('shop.contact');


Route::middleware(Auth::class)->prefix('dashboard')->group(function(){
Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');

Route::resource("admin" , AdminController::class );
Route::resource("category" , CategoryController::class);
Route::get('order', [OrderController::class, 'index'])->name('order.index');
Route::resource("product" , ProductController::class);

});



Route::controller(AdminAuthController::class)->prefix('dashboard')->group(function(){

Route::get('login' , 'login_form')->name('dashboard.login');
Route::post('login/check' ,  'login_check')->name('dashboard.check');
Route::get('logout', 'logout')->name('dashboard.logout');

});
