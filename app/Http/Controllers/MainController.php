<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class MainController extends Controller
{
    public function view() {
        $books = Book::all();
        return view('pages.main', compact('books'));
    }
}