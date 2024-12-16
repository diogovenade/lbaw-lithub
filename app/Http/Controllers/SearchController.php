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
        $query = trim($request->input('q'));
        $type = $request->input('searchType');
        $orderBy = $request->input('orderBy', '');
        
        // Convert genres input to an array if it is a comma-separated string
        $genresInput = $request->input('genres', []);
        $genres = is_string($genresInput) ? explode(',', $genresInput) : $genresInput;

        // Language Input
        $languagesInput = $request->input('languages', []);
        $languages = is_string($languagesInput) ? explode(',', $languagesInput) : $languagesInput;
        
        // Capture min_price and max_price
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        
        if ($query === '') {
            return redirect('/');
        }
        
        if ($type === 'Books') {
            $books = Book::searchBooks($query, $orderBy, $genres, $languages, $minPrice, $maxPrice);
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

    public function adminAuthorSearch(Request $request)
    {
        $this->authorize('adminSearch', SearchPolicy::class);
        $q = $request->input('adminQuery');
        $authors = Author::searchAuthors($q);
        return response()->json($authors);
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