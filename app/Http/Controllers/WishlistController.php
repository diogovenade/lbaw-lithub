<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;



class WishlistController extends Controller
{
    public function view() {
        $user = Auth::user();

        if (!$user) {
            abort(403, 'Unauthorized action.');
        }

        $wishlist = Wishlist::where('user_id', Auth::id())->with('book')->get()->sortByDesc(function ($item) {
            return $item->book->stock;
        });

        foreach ($wishlist as $item) {
            $path = 'images/covers/' . $item->book->isbn . '.jpg';
            $item->book->cover = file_exists(public_path($path)) ? asset($path) : asset('noBookCover.jpg');
        }

        return view('pages.wishlist', compact('wishlist', 'user'));
    }

    public function add($bookId) {
        $userId = Auth::id();
        $inWishlist = Wishlist::where('user_id', $userId)->where('book_id', $bookId)->first();
        if (!$inWishlist) {
            Wishlist::create([
                'user_id' => $userId,
                'book_id' => $bookId
            ]);
        }

        return response()->json(['success' => true]);
    }

    public function remove($bookId)
    {
        $userId = Auth::id();
        
        $inWishlist = Wishlist::where('user_id', $userId)
                            ->where('book_id', $bookId)
                            ->first();

        if ($inWishlist) {
            $inWishlist->delete();
        }

        return response()->json(['success' => true]);
    }

}
