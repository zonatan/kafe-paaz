<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\TableController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use SimpleSoftwareIO\QrCode\Facades\QrCode; // TAMBAHKAN INI

// Homepage - Redirect ke meja default
Route::get('/', function () {
    return redirect()->route('customer.menu', ['table' => 'T01']);
});

// Customer routes (no authentication required)
Route::prefix('table/{table}')->group(function () {
    Route::get('/', [OrderController::class, 'showMenu'])->name('customer.menu');
    Route::post('/cart/add', [OrderController::class, 'addToCart'])->name('customer.cart.add');
    Route::get('/cart', [OrderController::class, 'getCart'])->name('customer.cart.get');
    Route::post('/cart/update', [OrderController::class, 'updateCart'])->name('customer.cart.update');
    Route::post('/cart/remove', [OrderController::class, 'removeFromCart'])->name('customer.cart.remove');
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('customer.checkout');
    Route::get('/order/{order}/status', [OrderController::class, 'orderStatus'])->name('customer.order-status');
    Route::get('/order/{order}/status/json', [OrderController::class, 'getOrderStatus'])->name('customer.order-status.json');
});



// Auth routes (Breeze)
Route::middleware('auth')->group(function () {
    // Dashboard redirect based on role
    Route::get('/dashboard', function () {
        if (auth()->user()->is_admin) { // Error ini akan hilang setelah clear cache
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('customer.menu', ['table' => 'T01']);
    })->name('dashboard');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin routes (require admin role)
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        
        // Order Management
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
        Route::post('/orders/{order}/payment-status', [AdminOrderController::class, 'updatePaymentStatus'])->name('orders.updatePaymentStatus');
        Route::get('/kitchen', [AdminOrderController::class, 'kitchenDisplay'])->name('kitchen.display');
        Route::get('/kitchen-data', [AdminOrderController::class, 'getKitchenData'])->name('kitchen.data');
        Route::get('/kitchen/check-new', [AdminOrderController::class, 'checkNewOrders'])->name('kitchen.check-new');



        Route::prefix('menus')->name('menus.')->group(function () {
    Route::get('/', [MenuController::class, 'index'])->name('index');
    Route::post('/', [MenuController::class, 'store'])->name('store');
    Route::put('/{menu}', [MenuController::class, 'update'])->name('update');
    Route::delete('/{menu}', [MenuController::class, 'destroy'])->name('destroy');
    Route::post('/{menu}/availability', [MenuController::class, 'updateAvailability'])->name('update-availability');
});
        
        // Table Management & QR Code
        Route::prefix('tables')->name('tables.')->group(function () {
            Route::get('/', [TableController::class, 'index'])->name('index');
            Route::post('/', [TableController::class, 'store'])->name('store');
            Route::put('/{table}', [TableController::class, 'update'])->name('update');
            Route::delete('/{table}', [TableController::class, 'destroy'])->name('destroy');
            Route::get('/{table}/qr-code', [TableController::class, 'generateQRCode'])->name('qr-code');
            Route::get('/{table}/download-qr', [TableController::class, 'downloadQRCode'])->name('download-qr');
            Route::get('/bulk-generate', [TableController::class, 'bulkGenerate'])->name('bulk-generate');
        });
    });
});

require __DIR__.'/auth.php';