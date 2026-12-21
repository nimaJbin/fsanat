<?php

use App\Http\Controllers\Admin\AdminAuthenticatedSessionController;
use App\Http\Controllers\Admin\ApprovalController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ImportController as AdminImportController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PasswordController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProductFreezeController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ShippingController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\WalletController as AdminWalletController;
use App\Http\Controllers\Customer\AuthController as CustomerAuthController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\NotificationController as CustomerNotificationController;
use App\Http\Controllers\Customer\ProfileController as CustomerProfileController;
use App\Http\Controllers\Customer\TicketController as CustomerTicketController;
use App\Http\Controllers\Customer\WalletController as CustomerWalletController;
use App\Http\Controllers\Public\CategoryController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

// Public storefront routes
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}/{slug}', [ProductController::class, 'show'])->whereNumber('id')->name('products.show');
Route::get('/categories/{id}/{slug}', [CategoryController::class, 'show'])->whereNumber('id')->name('categories.show');

// Customer account
Route::middleware('guest')->group(function () {
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('customer.login');
    Route::post('/login', [CustomerAuthController::class, 'login'])->name('customer.login.store');
    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('customer.register');
    Route::post('/register', [CustomerAuthController::class, 'register'])->name('customer.register.store');
});
Route::post('/logout', [CustomerAuthController::class, 'logout'])->middleware('auth')->name('customer.logout');

// Session cart is available to guests; placing an order requires a customer account.
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/{product}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/{product}', [CartController::class, 'remove'])->name('cart.remove');

Route::middleware(['auth', 'customer'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/orders', [CheckoutController::class, 'orders'])->name('customer.orders.index');
    Route::get('/orders/{order}', [CheckoutController::class, 'show'])->whereNumber('order')->name('customer.orders.show');
    Route::get('/tickets', [CustomerTicketController::class, 'index'])->name('customer.tickets.index');
    Route::get('/tickets/create', [CustomerTicketController::class, 'create'])->name('customer.tickets.create');
    Route::post('/tickets', [CustomerTicketController::class, 'store'])->name('customer.tickets.store');
    Route::get('/tickets/{ticket}', [CustomerTicketController::class, 'show'])->whereNumber('ticket')->name('customer.tickets.show');
    Route::post('/tickets/{ticket}/reply', [CustomerTicketController::class, 'reply'])->whereNumber('ticket')->name('customer.tickets.reply');
    Route::get('/profile/edit', [CustomerProfileController::class, 'edit'])->name('customer.profile.edit');
    Route::put('/profile', [CustomerProfileController::class, 'update'])->name('customer.profile.update');
    Route::get('/wallet', [CustomerWalletController::class, 'index'])->name('customer.wallet.index');
    Route::get('/notifications', [CustomerNotificationController::class, 'index'])->name('customer.notifications.index');
    Route::put('/notifications/{notification}/read', [CustomerNotificationController::class, 'read'])
        ->whereNumber('notification')
        ->name('customer.notifications.read');
});

// Admin routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AdminAuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('login', [AdminAuthenticatedSessionController::class, 'store'])->name('login.store');
    });

    Route::middleware(['auth', 'staff'])->group(function () {
        Route::get('dashboard', DashboardController::class)->name('dashboard');
        Route::resource('brands', BrandController::class)->except('show');
        Route::resource('categories', AdminCategoryController::class)->except('show');
        Route::resource('products', AdminProductController::class)->except('show');
        Route::resource('orders', AdminOrderController::class)->only(['index', 'show', 'update']);
        Route::get('tickets', [AdminTicketController::class, 'index'])->name('tickets.index');
        Route::get('tickets/{ticket}', [AdminTicketController::class, 'show'])->whereNumber('ticket')->name('tickets.show');
        Route::put('tickets/{ticket}', [AdminTicketController::class, 'update'])->whereNumber('ticket')->name('tickets.update');
        Route::post('tickets/{ticket}/reply', [AdminTicketController::class, 'reply'])->whereNumber('ticket')->name('tickets.reply');
        Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
        Route::put('users/{user}', [AdminUserController::class, 'update'])->whereNumber('user')->name('users.update');
        Route::get('imports', [AdminImportController::class, 'index'])->name('imports.index');
        Route::get('imports/create', [AdminImportController::class, 'create'])->name('imports.create');
        Route::post('imports', [AdminImportController::class, 'store'])->name('imports.store');
        Route::get('approvals', [ApprovalController::class, 'index'])->name('approvals.index');
        Route::get('approvals/{order}', [ApprovalController::class, 'show'])->whereNumber('order')->name('approvals.show');
        Route::put('approvals/{order}', [ApprovalController::class, 'update'])->whereNumber('order')->name('approvals.update');
        Route::get('shipments', [ShippingController::class, 'index'])->name('shipments.index');
        Route::get('shipments/{order}', [ShippingController::class, 'show'])->whereNumber('order')->name('shipments.show');
        Route::post('shipments/{order}', [ShippingController::class, 'store'])->whereNumber('order')->name('shipments.store');
        Route::put('shipments/{shipment}', [ShippingController::class, 'update'])->whereNumber('shipment')->name('shipments.update');
        Route::get('wallets', [AdminWalletController::class, 'index'])->name('wallets.index');
        Route::get('wallets/{user}', [AdminWalletController::class, 'show'])->whereNumber('user')->name('wallets.show');
        Route::post('wallets/{user}', [AdminWalletController::class, 'adjust'])->whereNumber('user')->name('wallets.adjust');
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
        Route::put('notifications/{notification}/read', [AdminNotificationController::class, 'read'])->name('notifications.read');
        Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
        Route::put('products/{product}/freeze', [ProductFreezeController::class, 'update'])->name('products.freeze');
        Route::get('settings/password', [PasswordController::class, 'edit'])->name('password.edit');
        Route::put('settings/password', [PasswordController::class, 'update'])->name('password.update');
        Route::post('logout', [AdminAuthenticatedSessionController::class, 'destroy'])->name('logout');
    });
});
