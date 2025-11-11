<?php

use App\Http\Controllers\BrandsController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

// route::get('/products', [ProductController::class, 'index'])->name('products.index');

// Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');

// Route::post('/products', [ProductController::class, 'store'])->name('products.store');

// Route::get('products/{id}', [ProductController::class, 'show'])->name('products.show');

// Route untuk menampilkan form edit produk berdasarkan ID
// Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');

// // Route untuk memperbarui produk berdasarkan ID
// Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');

// // Route untuk menghapus produk berdasarkan ID
// Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

Route::resource('products', ProductController::class);
Route::resource('categories', CategoriesController::class);
Route::resource('brands', BrandsController::class);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('index');

