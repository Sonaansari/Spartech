<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;



Route::get('/', function () {
    return view('welcome');
});
Route::get('/dashboard', function () {
    return view('admin/index');
}); 
Route::get('add-category', [ProductController::class, 'index'])->name('add-category');

Route::post('/admin/categories/store', [ProductController::class, 'store'])->name('admin.categories.store');
Route::delete('/category/{id}', [ProductController::class, 'destroy'])->name('category.destroy');
Route::post('/category/{id}', [ProductController::class, 'update'])->name('category.update');