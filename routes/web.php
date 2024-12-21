<?php
use App\Http\Controllers\CartItemController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\MainPageController;
use App\Http\Controllers\Auth\RecoverPasswordController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AboutPageController;
use App\Http\Controllers\SearchController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

use App\Http\Controllers\BookController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\CategoryController;


use App\Http\Controllers\AuthorController;
use App\Http\Controllers\AuthorListController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\WishlistController;

use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PayPalController;
use App\Http\Controllers\ApiCountController;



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
    Route::get('/admin','showAdmin')->name('Admin.Page');
    Route::post('/toggleBlockUser','toggleBlock')->name('Admin.blockUser');
    Route::post('/banUser','ban')->name('Admin.banUser');


    Route::post('/file/upload', [FileController::class, 'upload']);
    Route::post('/file/remove', [FileController::class, 'remove']);
    Route::delete('/user/{id}', [UserController::class, 'deleteUser'])->name('user.delete');
});

//Book
Route::controller(BookController::class)->group(function () {
    Route::get('/books/{id}', 'show')->name('book.show');;
}); 

// Mainpage
Route::controller(MainPageController::class)->group(function () {
    Route::get('/','view')->name('mainpage');
});

// About
Route::controller(AboutPageController::class)->group(function () {
    Route::get('/about', 'view')->name('aboutpage');
});

// Search
Route::controller(SearchController::class)->group(function () {
    Route::get('/search', 'search')->name('search');
    Route::post('/admin-book-search','adminBookSearch')->name('admin.Book.Search');
    Route::post('/admin-author-search','adminAuthorSearch')->name('admin.Author.Search');
    Route::get('/userSearch','AdminUserSearch')->name('admin.search.authors');
    Route::post('/admin-book-list','adminBookList')->name('admin.Book.List');
    Route::post('/admin-order-search','adminOrderSearch')->name('admin.Order.Search');
});

 
// Admin
Route::controller(UserController::class)->group(function () {
    Route::get('/addBook', 'showManageBookForm')->name('AddBookForm');
    Route::get('/editBook/{id}', 'showManageBookForm')->name('EditBookForm');
    Route::get('/addAuthor', 'showManageAuthorForm')->name('AddAuthorForm');
    Route::get('/editAuthor/{id}', 'showManageAuthorForm')->name('EditAuthorForm');


    Route::post('/deleteUser/{id}', 'deleteUser')->name('deleteUser');
    Route::post('/togglePromoteUser', 'toggleAdmin')->name('toggleAdmin');
    Route::get('/user/{id}/edit', [UserController::class, 'edit'])->name('admin.user.edit');
    Route::put('/user/{id}/edit', [UserController::class, 'update'])->name('admin.user.update');
});

Route::controller(BookController::class)->group(function () {
    Route::post('/addBook', 'addBook')->name('AddBook');
    Route::post('/editBook', 'editBook')->name('EditBook');
});

// Author List
Route::controller(AuthorListController::class)->group(function () {
    Route::get('/authorlist', 'view')->name('authorlist.view'); // Display the list of authors
    Route::get('/authorlist/filter/{letter}', 'filterByLetter')->name('authorlist.filter'); // Filter authors by letter
});

// Author 
Route::controller(AuthorController::class)->group(function () {
    Route::get('/authors/{id}', 'show')->name('authors.show'); // Show individual author
    Route::post('/addAuthor', 'addAuthor')->name('AddAuthor'); // Add an Author
    Route::post('/editAuthor', 'editAuthor')->name('EditAuthor'); //Edit an existing Author
});

// Cart
Route::controller(CartItemController::class)->group(function () {
    Route::get('/cart', 'view')->name('cart.view');
    Route::get('/cart/count', 'cartItemCount')->name('cart.count');
    Route::post('/cart/update/{id}', 'update')->name('cart.update');
    Route::post('/cart/remove/{id}', 'remove')->name('cart.remove');
    Route::post('/cart/add', 'add')->name('cart.add');
    Route::post('/cart/checkout', 'checkout')->name('cart.checkout');
    Route::get('/cart/payment', 'showPaymentForm')->name('cart.payment');
    Route::post('/cart/payment', 'showPaymentForm')->name('cart.payment.process');
    Route::post('/cart/paypal', [PayPalController::class, 'createPayment'])->name('cart.paypal');
    Route::get('/cart/paypal/success', [PayPalController::class, 'executePayment'])->name('cart.paypal.success');
    Route::get('/cart/paypal/cancel', [PayPalController::class, 'cancelPayment'])->name('cart.paypal.cancel');
});

// Order
Route::controller(OrderController::class)->group(function () {
    Route::get('/active-orders/{id}','list')->name('activeOrders.list');
    Route::post('activeOrders/update','updateActive')->name('order.active.update');
    Route::delete('/order/{order}', [OrderController::class, 'cancel'])->name('order.cancel');
});

// Reviews
Route::controller(ReviewController::class)->group(function () {
    Route::post('/reviews', 'store')->name('reviews.store');
    Route::delete('/reviews/{review}','delete')->name('reviews.delete');
    Route::put('/reviews/{review}', 'update')->name('reviews.update');    
});


Route::controller(WishlistController::class)->group(function () {
    Route::get('/wishlist', 'view')->name('wishlist.view');
    Route::post('/wishlist/add/{book}', 'add')->name('wishlist.add');
    Route::post('/wishlist/remove/{book}', 'remove')->name('wishlist.remove');
});

Route::controller(RecoverPasswordController::class)->group(function () {
    Route::get('/recoverpassword', 'view')->name('recoverpassword');
    Route::post('/recoverpassword/send', 'send')->name('recoverpassowrd.send');
    Route::get('/recoverpassword/reset/{token}', 'showResetForm')->name('recoverpassword.showresetform');
    Route::post('/recoverpassword/reset', 'reset')->name('recoverpassword.reset');
});
// Notifications
Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
Route::delete('/notifications/delete', [NotificationController::class, 'delete'])->name('notifications.delete');

// Category
Route::controller(CategoryController::class)->group(function () {
    Route::get('/addCategory', 'addForm')->name('addCategoryForm');
    Route::get('remCategory', 'remForm')->name('remCategoryForm');
    Route::post('/addCategoryAction', 'add')->name('addCategory');
    Route::post('/remCategoryAction', 'remove')->name('remCategory');

});

Route::get('/help', function () {
    return view('pages.help');
});