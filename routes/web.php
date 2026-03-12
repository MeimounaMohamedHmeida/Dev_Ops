<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\AdminProductController;


Route::get('/', [ProductController::class, 'home'])->name('home');



///////////////////////

Route::get('/product', [App\Http\Controllers\Admin\AdminProductController::class, 'index'])->name('admin.index');

Route::get('/product/create', [App\Http\Controllers\Admin\AdminProductController::class, 'create'])->name('admin.create');

Route::post('/product', [App\Http\Controllers\Admin\AdminProductController::class, 'store'])->name('admin.store');

Route::get('/product{id}', [App\Http\Controllers\Admin\AdminProductController::class, 'show'])->name('admin.show');

Route::get('/product/{id}/edit', [App\Http\Controllers\Admin\AdminProductController::class, 'edit'])->name('admin.edit');

Route::put('/product/{id}', [App\Http\Controllers\Admin\AdminProductController::class, 'update'])->name('admin.update');

Route::delete('/product/{id}', [App\Http\Controllers\Admin\AdminProductController::class, 'destroy'])->name('admin.destroy');


Route::get('/invoice/{id}', [App\Http\Controllers\Admin\AdminProductController::class, 'invoice'])->name('admin.invoice');
