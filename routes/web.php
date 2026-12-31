<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// Public Landing Page & Catalog
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk/{product:slug}', [HomeController::class, 'show'])->name('products.show');

// Cart
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('cart.add');
Route::patch('/keranjang/{variantId}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{variantId}', [CartController::class, 'remove'])->name('cart.remove');

// Authentication (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:10,1');

    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:10,1');

    Route::get('/lupa-kata-sandi', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/lupa-kata-sandi', [AuthController::class, 'sendResetLink'])
        ->middleware('throttle:5,1')
        ->name('password.email');
    Route::get('/reset-kata-sandi/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-kata-sandi', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Customer Checkout & Orders
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order:order_number}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{order:order_number}/bukti', [OrderController::class, 'uploadProof'])
        ->middleware('throttle:10,1')
        ->name('orders.upload-proof');
    Route::get('/pesanan/{order:order_number}/bukti/{payment}', [OrderController::class, 'showProof'])
        ->name('orders.proof.show');
    Route::post('/pesanan/{order:order_number}/catatan', [OrderController::class, 'addNote'])
        ->name('orders.notes.store');
    Route::post('/pesanan/{order:order_number}/terima', [OrderController::class, 'confirmReceived'])
        ->name('orders.confirm-received');
});

// Admin Panel (Strictly auth + admin role)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/kategori', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/kategori', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/kategori/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/kategori/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/produk', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/produk/tambah', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/produk', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/produk/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/produk/{product}', [AdminProductController::class, 'update'])->name('products.update');
    Route::patch('/produk/{product}/toggle', [AdminProductController::class, 'toggleActive'])->name('products.toggle');
    Route::post('/produk/{product}/varian', [AdminProductController::class, 'storeVariant'])->name('products.variants.store');
    Route::put('/produk/{product}/varian/{variant}', [AdminProductController::class, 'updateVariant'])->name('products.variants.update');
    Route::delete('/produk/{product}/varian/{variant}', [AdminProductController::class, 'destroyVariant'])->name('products.variants.destroy');

    Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order:order_number}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{order:order_number}/terima-pembayaran', [AdminOrderController::class, 'approvePayment'])->name('orders.approve-payment');
    Route::post('/pesanan/{order:order_number}/tolak-pembayaran', [AdminOrderController::class, 'rejectPayment'])->name('orders.reject-payment');
    Route::post('/pesanan/{order:order_number}/siap-kirim', [AdminOrderController::class, 'markReadyOrDelivering'])->name('orders.ready');
    Route::post('/pesanan/{order:order_number}/batalkan', [AdminOrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/pesanan/{order:order_number}/catatan', [AdminOrderController::class, 'replyNote'])->name('orders.reply-note');
    Route::patch('/pesanan/{order:order_number}/alamat', [AdminOrderController::class, 'updateAddress'])->name('orders.update-address');

    Route::get('/pengaturan', [AdminSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/pengaturan', [AdminSettingController::class, 'update'])->name('settings.update');
});
