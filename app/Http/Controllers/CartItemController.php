<?php
namespace App\Http\Controllers;

use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Book;

class CartItemController extends Controller
{
    public function view()
    {
        $cart = CartItem::where('user_id', Auth::id())->with('book')->get();
        return view('pages.cart', compact('cart'));
    }

    public function add(Request $request)
    {
        $book = Book::findOrFail($request->book_id);
    
        if ($book->stock <= 0) {
            return response()->json(['success' => false, 'message' => 'Book must have stock greater than 0 to be added to cart']);
        }
    
        $cartItem = CartItem::where('user_id', Auth::id())
                            ->where('book_id', $request->book_id)
                            ->first();
    
        if ($cartItem) {
            return response()->json(['success' => false, 'message' => 'Book is already in the cart']);
        } else {
            CartItem::create([
                'user_id' => Auth::id(),
                'book_id' => $request->book_id,
                'quantity' => 1,
            ]);
        }
    
        return response()->json(['success' => true, 'message' => 'Book added to cart successfully']);
    }

    public function update(Request $request, $id)
    {
        $cartItem = CartItem::findOrFail($id);
        $book = $cartItem->book;

        if ($request->quantity > $book->stock) {
            return response()->json(['success' => false, 'message' => 'Insufficient stock']);
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return response()->json(['success' => true]);
    }

    public function remove($id)
    {
        $cartItem = CartItem::findOrFail($id);
        $cartItem->delete();

        return response()->json(['success' => true]);
    }
}