<?php

use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return view('admin.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->controller(UserController::class)->group(function () {
    Route::get('/users', 'index')->name('admin.users.index');
    Route::get('/users/create', 'create')->name('admin.users.create');
    Route::post('/users', 'store')->name('admin.users.store');
    Route::get('/users/{user}', 'show')->name('admin.users.show');
    Route::get('/users/{user}/edit', 'edit')->name('admin.users.edit');
    Route::put('/users/{user}', 'update')->name('admin.users.update');
    Route::delete('/users/{user}', 'destroy')->name('admin.users.destroy');
});

Route::middleware('auth')->controller(ProfileController::class)->group(function () {
    Route::get('/profile', 'edit')->name('profile.edit');
    Route::patch('/profile', 'update')->name('profile.update');
    Route::delete('/profile', 'destroy')->name('profile.destroy');
});

use App\Http\Controllers\ProductController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/kasir', [CashierController::class, 'index'])->name('cashier.index');

    Route::resource('products', ProductController::class)
        ->except('show')
        ->names('admin.products');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('bahan-baku', BahanBakuController::class)->names('admin.bahanbaku');
});

require __DIR__.'/auth.php';
