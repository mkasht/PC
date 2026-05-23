<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebController;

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

Route::get('/home', [App\Http\Controllers\HomeController::class, 'home'])->name('home');
Route::get('/', [App\Http\Controllers\WebController::class, 'index'])->name('index');

Route::get('/catalog', [App\Http\Controllers\WebController::class, 'catalog'])->name('catalog');
Route::get('/cart/{id}', [App\Http\Controllers\WebController::class, 'cart'])->name('index');
Route::get('/service/{id}', [App\Http\Controllers\WebController::class, 'showService'])->name('service.show');

Route::get('/admin', [App\Http\Controllers\WebController::class, 'admin'])->name('admin');
Route::post('/admin/product/add', [WebController::class, 'addProduct'])->name('admin.product.add');
Route::get('/admin/product/{id}/edit', [App\Http\Controllers\WebController::class, 'editProduct'])->name('admin.product.edit');
Route::post('/admin/product/{id}/update', [App\Http\Controllers\WebController::class, 'updateProduct'])->name('admin.product.update');
Route::post('/admin/product/{id}/delete', [App\Http\Controllers\WebController::class, 'deleteProduct'])->name('admin.product.delete');

Route::post('/addCategory', [WebController::class, 'addCategory'])->name('addCategory');
Route::post('/dellCategory', [WebController::class, 'dellCategory'])->name('dellCategory');

Route::get('/cart', [App\Http\Controllers\WebController::class, 'showCart'])->name('cart');
Route::post('/cart/add/{id}', [App\Http\Controllers\WebController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/remove/{id}', [App\Http\Controllers\WebController::class, 'removeFromCart'])->name('cart.remove');

Route::get('/profile', [App\Http\Controllers\WebController::class, 'profile'])->name('profile')->middleware('auth');
Route::post('/profile/update', [App\Http\Controllers\WebController::class, 'updateProfile'])->name('profile.update')->middleware('auth');
Route::post('/profile/password', [App\Http\Controllers\WebController::class, 'updatePassword'])->name('profile.password')->middleware('auth');

Route::get('/checkout', [App\Http\Controllers\WebController::class, 'checkout'])->name('checkout')->middleware('auth');
Route::post('/checkout', [App\Http\Controllers\WebController::class, 'placeOrder'])->name('checkout.place')->middleware('auth');
Route::get('/orders', [App\Http\Controllers\WebController::class, 'myOrders'])->name('orders')->middleware('auth');

// Статистика
Route::get('/admin/statistics', [WebController::class, 'getStatistics'])->name('admin.statistics');

// Управление заказами
Route::get('/admin/orders', [WebController::class, 'ordersList'])->name('admin.orders.list');
Route::get('/admin/order/{id}', [WebController::class, 'viewOrder'])->name('admin.order.view');
Route::post('/admin/order/{id}/status', [WebController::class, 'updateOrderStatus'])->name('admin.order.update-status');

// Отзывы и статьи
Route::get('/admin/reviews', [WebController::class, 'reviewsList'])->name('admin.reviews');
Route::post('/admin/review/{id}/moderate', [WebController::class, 'moderateReview'])->name('admin.review.moderate');
Route::delete('/admin/review/{id}', [WebController::class, 'deleteReview'])->name('admin.review.delete');

// Настройки
Route::get('/admin/contact-settings', [WebController::class, 'contactSettings'])->name('admin.contact.settings');
Route::post('/admin/contact-settings', [WebController::class, 'updateContactSettings'])->name('admin.contact.settings.update');

// Активность пользователей
Route::get('/admin/user-activity', [WebController::class, 'userActivity'])->name('admin.user.activity');

Route::get('/service/{id}', [WebController::class, 'showService'])->name('service.show');
Route::post('/service/{id}/review', [WebController::class, 'storeReview'])->name('review.store');

Route::put('/admin/reviews/{id}', [WebController::class, 'moderateReview'])->name('review.moderate');

Route::get('/service/{id}', [WebController::class, 'showService'])->name('service.show');
Route::post('/service/{id}/review', [WebController::class, 'storeReview'])->name('review.store');
Route::put('/admin/reviews/{id}', [WebController::class, 'moderateReview'])->name('review.moderate');
Route::get('/admin/reviews', [WebController::class, 'reviewsList'])->name('admin.reviews');

// Личный кабинет
Route::get('/dashboard', [WebController::class, 'dashboard'])->name('dashboard');
Route::get('/my-orders', [WebController::class, 'myOrders'])->name('my.orders');
Route::get('/order/{id}/view', [WebController::class, 'viewOrder'])->name('order.view');
Route::get('/order/{id}/repeat', [WebController::class, 'repeatOrder'])->name('order.repeat');
