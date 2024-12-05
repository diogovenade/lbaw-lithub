<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;

class AuthorListController extends Controller
{
    public function view(Request $request) {
        // Get all authors by default
        $authors = Author::all();
        return view('pages.authorlist', compact('authors'));
    }

    // Filter authors by the first letter of their name
    public function filterByLetter($letter) {
        // Find authors whose name starts with the given letter (case insensitive)
        $authors = Author::where('name', 'ilike', $letter . '%')->get();
        return view('pages.authorlist', compact('authors'));
    }
}
