<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Webhook\PaymentWebhookController;
use App\Livewire\AccountSettingsPage;
use App\Livewire\CartPage;
use App\Livewire\CheckoutPage;
use App\Livewire\HomePage;
use App\Livewire\NotificationList;
use App\Livewire\OrderDetail;
use App\Livewire\OrderList;
use App\Livewire\ProductCatalog;
use App\Livewire\ProductDetail;
use App\Livewire\SeasonalCollectionDetail;
use App\Livewire\ShopProfile;
use Illuminate\Support\Facades\Route;

Route::get('/', HomePage::class)->name('home');
Route::get('/katalog', ProductCatalog::class)->name('catalog');
Route::get('/produk/{slug}', ProductDetail::class)->name('products.show');
Route::get('/toko/{slug}', ShopProfile::class)->name('shops.show');

Route::middleware(['auth', 'not_locked'])->group(function () {
    Route::get('/keranjang', CartPage::class)->name('cart');
    Route::get('/checkout/{shop}', CheckoutPage::class)->name('checkout.show');
    Route::get('/pesanan-saya', OrderList::class)->name('orders.index');
    Route::get('/pesanan/{orderNumber}', OrderDetail::class)->name('orders.show');
    Route::get('/notifikasi', NotificationList::class)->name('notifications.index');
    Route::get('/akun', AccountSettingsPage::class)->name('account.settings');
});

Route::get('/etalase/{slug}', SeasonalCollectionDetail::class)->name('seasonal.show');

// Webhook QRIS Dinamis (Midtrans)
Route::post('/webhooks/payments/midtrans', [PaymentWebhookController::class, 'handle'])
    ->name('webhooks.payments.midtrans');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/masuk', [LoginController::class, 'login'])->name('login.store');
    Route::get('/daftar', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'register'])->name('register.store');
});

Route::post('/keluar', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
