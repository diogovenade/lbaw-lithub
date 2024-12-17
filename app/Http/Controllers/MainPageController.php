<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Support\Facades\Auth;
use App\Models\Wishlist;

class MainPageController extends Controller
{
    public function view() {
        $books = Book::mainPageBooks();
        $userId = Auth::id();
        $wishlist = Auth::check() ? Wishlist::where('user_id', $userId)->pluck('book_id')->toArray() : [];

        foreach ($books as $book) {
            $book->in_wishlist = in_array($book->id, $wishlist);
        }

        return view('pages.mainpage', ['books' => $books]);
    }
}