<?php

use App\Http\Controllers\CrudController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/products');
});

// CRUD routes tanpa resource
Route::get('/products', [CrudController::class, 'index'])->name('products.index');
Route::post('/products', [CrudController::class, 'store'])->name('products.store');
Route::get('/products/{id}/edit', [CrudController::class, 'edit'])->name('products.edit');
Route::patch('/products/{id}', [CrudController::class, 'update'])->name('products.update');
Route::delete('/products/{id}', [CrudController::class, 'destroy'])->name('products.destroy');

// ✅ route khusus untuk hapus banyak produk
Route::post('/products/bulk-delete', [CrudController::class, 'deleteSelected'])->name('products.bulk-delete');
