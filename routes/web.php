<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Auth\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AttributeController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\TraderController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\BankAccountController;
use App\Http\Controllers\Admin\UpiAccountController;
use App\Http\Controllers\Admin\NewArrivalController;
use App\Http\Controllers\Admin\QuoteController as AdminQuoteController;

//  Add this route first
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

Route::prefix('admin')->name('admin.')->group(function () {
    // Guest routes
    Route::middleware('guest:admin')->group(function () {
        Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('login', [AdminAuthController::class, 'login'])->name('login.submit');
    });

    // Protected admin routes
    Route::middleware('auth:admin')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');
    });

    // Category routes
    Route::get('add-category', [CategoryController::class, 'index'])->name('add-category');
    Route::post('admin/categories/store', [CategoryController::class, 'store'])->name('categories.store');
    Route::delete('category/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');
    Route::post('category/{id}', [CategoryController::class, 'update'])->name('category.update');

    // Attributes
    Route::get('attributes', [AttributeController::class, 'index'])->name('attributes.index');
    Route::post('attributes', [AttributeController::class, 'store'])->name('attributes.store');
    Route::put('attributes/{attribute}', [AttributeController::class, 'update'])->name('attributes.update');
    Route::delete('attributes/{attribute}', [AttributeController::class, 'destroy'])->name('attributes.destroy');

    Route::post('attributes/{attribute}/values', [AttributeController::class, 'addValue'])->name('attributes.values.add');
    Route::put('attributes/{attribute}/values/{valueId}', [AttributeController::class, 'updateValue'])->name('attributes.values.update');
    Route::delete('attributes/{attribute}/values/{valueId}', [AttributeController::class, 'deleteValue'])->name('attributes.values.delete');

    // Products
    
    Route::resource('products', ProductController::class)
    ->except(['show']); 
    
    // excludes the show route
     Route::delete('products/image/{id}', [ProductController::class, 'deleteImage'])
     ->name('products.image.delete');

    // Route::delete('products/images/{id}', [ProductController::class, 'products.image.delete']);
    Route::get('products/bulk-import', [ProductController::class, 'bulkImportForm'])->name('products.bulk-import.form');
    Route::post('products/bulk-import', [ProductController::class, 'bulkImport'])->name('products.bulk-import');
    Route::get('products/bulk-export', [ProductController::class, 'bulkExport'])->name('products.bulk-export');


    // Traders
    
    Route::get('traders/new', [TraderController::class, 'newTraders'])->name('traders.new');
    Route::get('traders/verified', [TraderController::class, 'verifiedTraders'])->name('traders.verified');
    Route::post('traders/{id}/verify', [TraderController::class, 'verifyTrader'])->name('traders.verify');


    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
    Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
    Route::post('/customers/{id}/block', [CustomerController::class, 'block'])->name('customers.block');
    Route::post('/customers/{id}/unblock', [CustomerController::class, 'unblock'])->name('customers.unblock');
    Route::delete('/customers/{id}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    
    
     // Bank Accounts
    Route::resource('bank-accounts', BankAccountController::class);
    Route::post('bank-accounts/{bankAccount}/toggle', [BankAccountController::class, 'toggleStatus'])->name('bank-accounts.toggle');

    // UPI / QR Accounts
    Route::resource('upi-accounts', UpiAccountController::class);
    Route::post('upi-accounts/{upiAccount}/toggle', [UpiAccountController::class, 'toggleStatus'])->name('upi-accounts.toggle');
    
    Route::resource('new-arrivals', NewArrivalController::class);

    Route::get('/quotes', [AdminQuoteController::class, 'index'])->name('quotes.index');
    Route::get('/quotes/{id}', [AdminQuoteController::class, 'show'])->name('quotes.show');

    
});
