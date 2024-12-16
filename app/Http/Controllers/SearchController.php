<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\User;
use App\Policies\SearchPolicy;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
 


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
            return view('pages.searchPage', ['books' => $books, 'type' => 'Books', 'query' => $query]);
        }
        else if ($type === 'Authors')
        {
            $authors = Author::searchAuthors($query); 
            return view('pages.searchPage', ['authors' => $authors, 'type' => 'Authors', 'query' => $query]);
        }
        else
        {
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

    public function adminBookSearch(Request $request)
    {
        try {
            // Check authorization first
            $this->authorize('adminSearch', SearchPolicy::class);
    
            // Make sure 'adminQuery' and 'booksToInclude' are passed in the request
            $q = $request->input('adminQuery');
            $booksToInclude = $request->input('booksToInclude');
    
            $books = Book::adminSearchBook($q, $booksToInclude);
    
            // Return a successful JSON response
            return response()->json($books);
    
        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('Error in adminBookSearch: ' . $e->getMessage());
    
            // Return a response with a 500 error
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }

    public function adminBookList(Request $request)
    {
        try {
            // Check authorization first
            $this->authorize('adminSearch', SearchPolicy::class);
    
            $booksToInclude = $request->input('booksToInclude');
            $books = Book::adminListBook($booksToInclude);
    
            // Return a successful JSON response
            return response()->json($books);
    
        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('Error in adminBookList: ' . $e->getMessage());
    
            // Return a response with a 500 error
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }
}