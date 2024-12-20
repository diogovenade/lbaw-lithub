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
        
        // Convert genres input to an array
        $genresInput = $request->input('genres', []);
        $genres = is_string($genresInput) ? explode(',', $genresInput) : $genresInput;
    
        // Language Input
        $languagesInput = $request->input('languages', []);
        $languages = is_string($languagesInput) ? explode(',', $languagesInput) : $languagesInput;
        
        // Price filters
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
    
        // Date filters
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        
        if ($query === '') {
            return redirect('/');
        }
        
        if ($type === 'Books') {
            $books = Book::searchBooks($query, $orderBy, $genres, $languages, $minPrice, $maxPrice, $startDate, $endDate);
            
            foreach ($books as $book) {
                $path = 'images/covers/' . $book->isbn . '.jpg';
                $book->cover = file_exists(public_path($path)) 
                    ? asset($path) 
                    : asset('images/covers/noBookCover.jpg');
            }

            return view('pages.searchPage', [
                'books' => $books,
                'type' => 'Books',
                'query' => $query,
                'orderBy' => $orderBy
            ]);
        } elseif ($type === 'Authors') {
            $authors = Author::searchAuthors($query);

            foreach ($authors as $author) {
                $path = 'author/' . $author->picture;
                $author->cover = file_exists(public_path($path)) 
                    ? asset($path) 
                    : asset('author/default-author.png');
            }

            return view('pages.searchPage', [
                'authors' => $authors,
                'type' => 'Authors',
                'query' => $query,
                'orderBy' => $orderBy
            ]);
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

    public function AdminUserSearch(Request $request) {
        try {
            $request->validate([
                'query' => 'nullable|string|max:255',
                'usersToInclude' => 'required|string|in:Normal,All,Blocked',  // Acceptable values: Normal, All, Blocked
                'page' => 'nullable|integer|min:1'
            ]);

            $query = trim($request->input('query'));
            $usersToInclude = $request->input('usersToInclude');
            $users = User::searchUsers($query, $usersToInclude,Auth::id());





            return response()->json([
                'data' => $users->items(),  // Users data for the current page
                'pagination' => [
                    'total' => $users->total(), // Total number of users
                    'per_page' => $users->perPage(), // Number of users per page
                    'current_page' => $users->currentPage(), // Current page number
                    'last_page' => $users->lastPage(), // Total number of pages
                    'next_page_url' => $users->nextPageUrl(), // URL for the next page (if exists)
                    'prev_page_url' => $users->previousPageUrl(), // URL for the previous page (if exists)
                ]
            ]);

        }catch(e){
            \Log::alert("e->getMessage()");

            \Log::alert(e->getMessage());
            return response()->json([]);
        }
    }

}