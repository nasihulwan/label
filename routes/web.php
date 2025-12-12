<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', \App\Http\Middleware\OnlyProductEditor::class])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('products-import', [\App\Http\Controllers\ProductController::class, 'import'])->name('products.import');
    Route::post('products-import/confirm', [\App\Http\Controllers\ProductController::class, 'importConfirm'])->name('products.import.confirm');
    Route::get('products-export', [\App\Http\Controllers\ProductController::class, 'export'])->name('products.export');
    Route::post('products-print', [\App\Http\Controllers\ProductController::class, 'print'])->name('products.print');

    Route::resource('products', \App\Http\Controllers\ProductController::class);

    Route::resource('categories', \App\Http\Controllers\CategoryController::class);
});

require __DIR__.'/auth.php';
