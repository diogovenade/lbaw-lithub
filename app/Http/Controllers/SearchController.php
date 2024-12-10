<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\User;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
 


class SearchController extends Controller
{
    public function search(Request $request) {
        $query = trim($request->input('q'));
        $type = $request->input('searchType');
        $orderBy = $request->input('orderBy', '');
    
        if ($query === '') {
            return redirect('/');
        }
    
        if ($type === 'Books') {
            $books = Book::searchBooks($query, $orderBy);
            return view('pages.searchPage', ['books' => $books, 'type' => 'Books', 'query' => $query]);
        } elseif ($type === 'Authors') {
            $authors = Author::searchAuthors($query);
            return view('pages.searchPage', ['authors' => $authors, 'type' => 'Authors', 'query' => $query]);
        } else {
            return redirect('/');
        }
    }

    public function searchUsers(Request $request) {
        $query  = trim($request->input('query'));
        if (!Auth::check() || !Auth::user()->is_admin)
        {
            return redirect('/');
        }
        $users = User::searchUsers($query);
        return view('pages.searchUsersPage', ['users' => $users,'query'=>$query]);

    }
}