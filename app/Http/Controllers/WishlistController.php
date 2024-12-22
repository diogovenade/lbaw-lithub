<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;



class WishlistController extends Controller
{
    public function view() {
        try{
            $this->authorize('viewWishlist');
            $user = Auth::user();

            $wishlist = Wishlist::where('user_id', Auth::id())->with('book')->get()->sortByDesc(function ($item) {
                return $item->book->stock;
            });

            return view('pages.wishlist', compact('wishlist', 'user'));
        } catch (e){
            if ($user->is_admin) {
                abort(403);
            }
            return redirect('/')->with('error','Cant open wish list');
        }
    }

    public function add($bookId) {
        try{
            $this->authorize('manageWishList',$bookId);
            $userId = Auth::id();
            $inWishlist = Wishlist::where('user_id', $userId)->where('book_id', $bookId)->first();
            if (!$inWishlist) {
                Wishlist::create([
                    'user_id' => $userId,
                    'book_id' => $bookId
                ]);
            }
            return response()->json(['success' => true]);
        } catch(e){
            return response()->json(['success' => false]);
        }
    }

    public function remove($bookId)
    {
        try{
            $this->authorize('manageWishList',$bookId);
            $userId = Auth::id();
            
            $inWishlist = Wishlist::where('user_id', $userId)
                                ->where('book_id', $bookId)
                                ->first();

            if ($inWishlist) {
                $inWishlist->delete();
            }

            return response()->json(['success' => true]);
        } catch(e){
            return response()->json(['success' => false]);
        }
    }

}
