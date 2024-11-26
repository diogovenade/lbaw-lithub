<?php
use App\Http\Controllers\CartItemController;
use App\Http\Controllers\MainPageController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AboutPageController;
use App\Http\Controllers\SearchController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

use App\Http\Controllers\BookController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;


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


// Authentication
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'authenticate');
    Route::get('/logout', 'logout')->name('logout');
});

Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'showRegistrationForm')->name('register');
    Route::post('/register', 'register');
});

// User
Route::controller(UserController::class)->group(function () {
    Route::get('/user/{user}', 'show')->name('user.profile');
    Route::put('/user/{user}', [UserController::class, 'update'])->name('user.update');
    Route::get('/admin','showAdmin')->name('Admin Page');
});

Route::controller(BookController::class)->group(function () {
    Route::get('/books/{id}', 'show');
}); 

// Mainpage
Route::controller(MainPageController::class)->group(function () {
    Route::get('/','view')->name('mainpage');
});

// ABOUT
Route::controller(AboutPageController::class)->group(function () {
    Route::get('/about', 'view')->name('aboutpage');
});

// Search
Route::controller(SearchController::class)->group(function () {
    Route::get('/search', 'search')->name('search');
    Route::get('/searchUsers','searchUsers')->name('searchUsers');
});

// Admin
Route::controller(UserController::class)->group(function () {
    Route::get('/addBook', 'showAddBookForm')->name('AddBookForm');
    Route::get('/editBook/{id}', 'showEditBookForm')->name('EditBookForm');

    
});
Route::controller(BookController::class)->group(function () {
    Route::post('/addBook', 'addBook')->name('AddBook');
    Route::post('/editBook', 'editBook')->name('EditBook');
});

// Cart
Route::controller(CartItemController::class)->group(function () {
    Route::get('/cart', 'view')->name('cart.view');
    Route::post('/cart/update/{id}', 'update')->name('cart.update');
    Route::post('/cart/remove/{id}', 'remove')->name('cart.remove');
    Route::post('/cart/add', 'add')->name('cart.add');
});

//Order
Route::controller(OrderController::class)->group(function () {
    Route::get('/activeOrders/{id}','list')->name('activeOrders.list');
    Route::post('activeOrders/update','updateActive')->name('order.active.update');
});