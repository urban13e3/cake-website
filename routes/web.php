<?php

use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\CakeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// Static public routes
Route::view('/', 'pages.home')->name('cakes.home');
Route::view('/about', 'pages.about')->name('cakes.about');
Route::view('/contact', 'pages.contact')->name('cakes.contact');

Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

// Public shop display 
Route::controller(CakeController::class)->prefix('shop')->name('cakes.')->group(function () {
    Route::get('/', 'index')->name('shop');
    Route::get('/cakes/{cake:name}', 'show')->name('show');
});

// Shopping cart
Route::controller(CartController::class)->prefix('cart')->name('cart.')->group(function () {
    Route::get('/', 'index')->name('index');      
    Route::post('/', 'add')->name('add');          
    Route::post('/remove', 'remove')->name('remove'); 
});

// Checkout order submission
Route::post('/checkout/order', [OrderController::class, 'store'])->name('checkout.order');

// AUTHENTICATED CUSTOMER ROUTES
Route::middleware(['auth'])->prefix('orders')->name('customer.orders.')->group(function () {
    Route::get('/', [CustomerOrderController::class, 'index'])->name('index');
    Route::get('/{id}', [CustomerOrderController::class, 'show'])->name('show');
    Route::patch('/{id}/cancel', [CustomerOrderController::class, 'cancel'])->name('cancel');
});

// SECURE ADMIN ROUTES (Protected by 'auth' and 'admin' middleware)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Admin Dashboard & Stock Control
    Route::controller(DashboardController::class)->group(function () {
        Route::get('/dashboard', 'index')->name('dashboard');
        Route::post('/cakes/{id}/update-stock', 'updateStock')->name('cakes.updateStock');
    });

    // Full CRUD Cake Management
    Route::controller(CakeController::class)->prefix('cakes')->name('cakes.')->group(function () {
        Route::get('/', 'adminIndex')->name('index');         // Route: /admin/cakes
        Route::get('/create', 'create')->name('create');      // Route: /admin/cakes/create
        Route::post('/', 'store')->name('store');             // Route: /admin/cakes
        Route::get('/{id}/edit', 'edit')->name('edit');       // Route: /admin/cakes/{id}/edit
        Route::put('/{id}', 'update')->name('update');        // Route: /admin/cakes/{id}
        Route::delete('/{id}', 'destroy')->name('destroy');   // Route: /admin/cakes/{id}
    });

    // Orders Management
    Route::controller(AdminOrderController::class)->prefix('orders')->name('orders.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{id}', 'show')->name('show');
        Route::patch('/{id}/status', 'updateStatus')->name('updateStatus');
    });

    // Contact message management 
    Route::controller(ContactMessageController::class)->prefix('messages')->name('messages.')->group(function () {
        Route::get('/', 'index')->name('index');              // Route: /admin/messages
        Route::get('/{id}', 'show')->name('show');            // Route: /admin/messages/{id}
        Route::patch('/{id}/read', 'markAsRead')->name('read'); // Route: /admin/messages/{id}/read
        Route::delete('/{id}', 'destroy')->name('destroy');   // Route: /admin/messages/{id}
    });

});

require __DIR__.'/auth.php';