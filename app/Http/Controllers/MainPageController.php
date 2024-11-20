<?php

namespace App\Http\Controllers;

use App\Models\Book;

class MainPageController extends Controller
{
    public function view() {

        $books = Book::mainPageBooks();
        return view('pages.mainpage', ['books' => $books]);
    }
}
