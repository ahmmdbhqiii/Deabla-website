<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

// Halaman Publik Store
Route::get('/', [StoreController::class, 'home'])->name('store.home');
Route::get('/blog', [StoreController::class, 'blog'])->name('store.blog');
Route::get('/contact', [StoreController::class, 'contact'])->name('store.contact');

// Simpan Order dari Frontend Checkout
Route::post('/simpan-order', [OrderController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('order.store');

// Autentikasi Admin
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('admin.login.submit');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Portal Admin Terproteksi
Route::middleware('admin.auth')->group(function (): void {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/stock/{id}', [AdminController::class, 'updateStock'])->name('admin.updateStock');
    Route::post('/admin/product/store', [AdminController::class, 'storeProduct'])->name('admin.storeProduct');
    Route::delete('/admin/product/delete/{id}', [AdminController::class, 'deleteProduct'])->name('admin.deleteProduct');
    Route::post('/admin/order/status/{id}', [AdminController::class, 'updateOrderStatus'])->name('admin.updateOrderStatus');
    Route::delete('/admin/order/delete/{id}', [AdminController::class, 'deleteOrder'])->name('admin.deleteOrder');
});
