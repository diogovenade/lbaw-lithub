<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Order;
use App\Models\User;
use App\Policies\SearchPolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
 


class SearchController extends Controller
{
    public function search(Request $request) {
        try{
            $query = trim($request->input('q'));
            if ($query === '') {
                return redirect('/');
            }
            $type = $request->input('searchType');
            $orderBy = $request->input('orderBy', '');
            
            $genresInput = $request->input('genres', []);
            $genres = is_string($genresInput) ? explode(',', $genresInput) : $genresInput;
        
            $languagesInput = $request->input('languages', []);
            $languages = is_string($languagesInput) ? explode(',', $languagesInput) : $languagesInput;
            
            $minPrice = $request->input('min_price');
            $maxPrice = $request->input('max_price');
        
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');

            
            if ($type === 'Books') {
                $books = Book::searchBooks($query, $orderBy, $genres, $languages, $minPrice, $maxPrice, $startDate, $endDate);

                return view('pages.searchPage', [
                    'books' => $books,
                    'type' => 'Books',
                    'query' => $query,
                    'orderBy' => $orderBy
                ]);
            } elseif ($type === 'Authors') {
                $authors = Author::searchAuthors($query);

                return view('pages.searchPage', [
                    'authors' => $authors,
                    'type' => 'Authors',
                    'query' => $query,
                    'orderBy' => $orderBy
                ]);
            } else {
                return redirect('/');
            }
        }catch(e){
            return redirect('/');
        }
    }

    
    public function searchUsers(Request $request) {
        try{
            $this->authorize('adminSearch');
            $request->validate([
                'query' => 'required|string',
            ]);
            $query  = trim($request->input('query'));
            $users = User::searchUsers($query);
            return view('pages.searchUsersPage', ['users' => $users,'query'=>$query]);
        }catch(e){
            return redirect()->back()->with('error', 'Cant open this page.');
        }
    }

    public function adminAuthorSearch(Request $request)
    {

        try{
            $this->authorize('adminSearch', SearchPolicy::class);
            $request->validate([
                'adminQuery' => 'required|string',
            ]);
            $q = $request->input('adminQuery');
            $authors = Author::searchAuthors($q);
            \Log::alert($authors);
            return response()->json($authors);
            
        }catch(e){
            return response()->json([
                'current_page' => -1,
                'data' => [],
                'error' => 'Cant open this page.'
            ]);
        }
    }

    public function adminBookSearch(Request $request)
    {
        try {
            $this->authorize('adminSearch', SearchPolicy::class);
    
            $q = $request->input('adminQuery');
            $booksToInclude = $request->input('booksToInclude');
    
            $books = Book::adminSearchBook($q, $booksToInclude);
    
            return response()->json($books);
    
        } catch (\Exception $e) {
            \Log::error('Error in adminBookSearch: ' . $e->getMessage());
    
            return response()->json([
                'current_page' => -1,
                'data' => [],
                'error' => 'Cant open this page.'
            ]);        
        }
    }

    public function adminBookList(Request $request)
    {
        try {
            $this->authorize('adminSearch', SearchPolicy::class);
    
            $booksToInclude = $request->input('booksToInclude');
            $books = Book::adminListBook($booksToInclude);
    
            return response()->json($books);
    
        } catch (\Exception $e) {
            \Log::error('Error in adminBookList: ' . $e->getMessage());
    
            return response()->json([
                'current_page' => -1,
                'data' => [],
                'error' => 'Cant open this page.'
            ]);
        }
    }

    public function adminOrderSearch(Request $request)
    {
        try {
            $this->authorize('adminSearch', SearchPolicy::class);
            $request->validate([
                'ordersToInclude' => 'required|string|in:Pending,Shipped,Delivered,Canceled,All',  // Acceptable values: Normal, All, Blocked
                'page' => 'required|int|min:1',  // Acceptable values: Normal, All, Blocked
            ]);
            $ordersToInclude = $request->input('ordersToInclude');
            $page = $request->input('page');

            $orders = Order::adminOrderSearch($ordersToInclude);
            $orders = $orders->with('user')->paginate(10, ['*'], 'page', $page);

            return response()->json([
                'orders' => $orders->items(),
                'pagination' => (string) $orders->links('pagination::bootstrap-4')
            ]);
    
        } catch (\Exception $e) {
            \Log::error('Error in SearchController adminOrderList: ' . $e->getMessage());
            return response()->json([
                'current_page' => -1,
                'data' => [],
                'error' => 'Cant open this page.'
            ]);        }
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
                    'total' => $users->total(), 
                    'per_page' => $users->perPage(), 
                    'current_page' => $users->currentPage(), 
                    'last_page' => $users->lastPage(), 
                    'next_page_url' => $users->nextPageUrl(), 
                    'prev_page_url' => $users->previousPageUrl(),
                ]
            ]);

        }catch(e){

            \Log::alert(e->getMessage());
            return response()->json([
                'current_page' => -1,
                'data' => [],
                'error' => 'Cant open this page.'
            ]);        }
    }

}