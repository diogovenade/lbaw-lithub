<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;



class WishlistController extends Controller
{
    public function view() {
        $wishlist = Wishlist::where('user_id', Auth::id())->with('book')->get()->sortByDesc(function ($item) {
            return $item->book->stock;
        });
        $user = Auth::user();
        return view('pages.wishlist', compact('wishlist', 'user'));
    }
}
