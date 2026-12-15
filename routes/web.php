<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    $categories = Product::select('category')
        ->selectRaw('MIN(image_url) as image_url')
        ->groupBy('category')
        ->orderBy('category')
        ->get();

    return view('home', compact('categories'));
})->name('home');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

Route::post('/register', [AuthController::class, 'register'])->name('register.store');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.store');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/cart/empty', [CartController::class, 'empty'])->name('cart.empty');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/register', [AdminController::class, 'showRegister'])->name('register');
    Route::post('/register', [AdminController::class, 'register']);

    Route::get('/login', [AdminController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminController::class, 'login']);

    Route::get('/home', [AdminController::class, 'home'])->name('home');

    Route::get('/products/add', [AdminController::class, 'showAddProduct'])->name('products.add');
    Route::post('/products/add', [AdminController::class, 'storeProduct']);

    Route::get('/products/edit/{id}', [AdminController::class, 'showEditProduct'])->name('products.edit');
    Route::post('/products/edit/{id}', [AdminController::class, 'updateProduct']);

    Route::get('/products/delete/{id}', [AdminController::class, 'deleteProduct'])->name('products.delete');

    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
});
