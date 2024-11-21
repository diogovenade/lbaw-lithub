<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;

use Illuminate\Http\Request;


class SearchController extends Controller
{
    public function search(Request $request) {
        $query  = trim($request->input('q'));
        if ($query === '')
        {
            redirect('/');
        }
        $type   = $request->input('searchType');

        if ($type === 'Books')
        {
            $books = Book::searchBooks($query);
            return view('pages.searchPage', ['books' => $books, 'type' => 'Books']);
        }
        else if ($type === 'Authors')
        {
            $authors = Author::searchAuthors($query); 
            return view('pages.searchPage', ['authors' => $authors, 'type' => 'Authors']);
        }
        else
        {
            redirect('/');
        }
    }
}
