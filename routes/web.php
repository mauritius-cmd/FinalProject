<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//AUTH ROUTESNYA
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//ADMIN ROUTES
Route::middleware (['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::resource('products', AdminController::class);
});

//USER ROUTES
Route::middleware(['auth', 'isUser'])->prefix('user')->name('user.')->group(function () {
    Route::get('/home', [UserController::class, 'index'])->name('home');
    Route::post('/cart', [UserController::class, 'addToCart'])->name('cart.add');
    Route::get('/faktur', [UserController::class, 'faktur'])->name('faktur');
    Route::post('/faktur', [UserController::class, 'storeFaktur'])->name('faktur.store');
    Route::get('/faktur/{id}', [UserController::class, 'showFaktur'])->name('faktur.show');
});
