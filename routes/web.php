<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Api\ProductController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// API Routes
Route::get('/api/products', [ProductController::class, 'index']);
Route::get('/api/products/{id}', [ProductController::class, 'show']);
Route::post('/api/products', [ProductController::class, 'store']);
Route::post('/api/products/{id}', [ProductController::class, 'update']); // Using POST for file uploads easier with Laravel
Route::delete('/api/products/{id}', [ProductController::class, 'destroy']);
Route::post('/api/contact', [\App\Http\Controllers\Api\ContactController::class, 'store']);
Route::get('/api/admin/contacts', [AdminController::class, 'apiContacts']);

// Admin Auth
Route::get('/admin/login', [AdminController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Admin Panel
Route::prefix('admin')->middleware('admin.auth')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/analytics', [AdminController::class, 'analytics'])->name('admin.analytics');
    Route::get('/product/create', [AdminController::class, 'create'])->name('admin.create');
    Route::post('/product/store', [AdminController::class, 'store'])->name('admin.store');
    Route::get('/product/{id}/edit', [AdminController::class, 'edit'])->name('admin.edit');
    Route::post('/product/{id}/update', [AdminController::class, 'update'])->name('admin.update');
    Route::post('/product/{id}/delete', [AdminController::class, 'destroy'])->name('admin.delete');
    Route::get('/contacts', [AdminController::class, 'contacts'])->name('admin.contacts');
    Route::post('/contacts/{id}/reply', [AdminController::class, 'replyContact'])->name('admin.contacts.reply');
    Route::post('/contacts/{id}/archive', [AdminController::class, 'archiveContact'])->name('admin.contacts.archive');
    
    // Order Management
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::get('/orders/{id}', [AdminController::class, 'orderDetails'])->name('admin.orders.details');
    Route::post('/orders/{id}/approve', [AdminController::class, 'approveOrder'])->name('admin.orders.approve');
    Route::post('/orders/{id}/reject', [AdminController::class, 'rejectOrder'])->name('admin.orders.reject');
    
    // Real-time Dashboard Data
    Route::get('/dashboard/data', [AdminController::class, 'dashboardData'])->name('admin.dashboard.data');
});

// Checkout API
Route::post('/api/orders', [\App\Http\Controllers\Api\OrderController::class, 'store']);
Route::get('/api/admin/orders', [\App\Http\Controllers\Api\OrderController::class, 'adminIndex']);
Route::put('/api/admin/orders/{id}/status', [\App\Http\Controllers\Api\OrderController::class, 'updatePaymentStatus']);
