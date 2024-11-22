<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;

class AuthorListController extends Controller
{
    public function view() {
        $authors = Author::all();
        return view('pages.authorlist', compact('authors'));
    }
}