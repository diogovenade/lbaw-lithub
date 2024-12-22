<?php
namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Payment;

class CartItemController extends Controller
{
    public function view()
    {

        $currentUser = Auth::user();
        if (!isset($currentUser)) {
            return redirect('/')->with('error','Not Logged In');
        }
        try{
            $this->authorize('showCartItem');
            $cart = CartItem::where('user_id', $currentUser->id)->with('book')->get();

            $total = 0;
    
            
            foreach ($cart as $item) {
                $item->cover = $item->book->getCoverImage();
        
                $item->total = $item->book->price * $item->quantity;
                $total += $item->total;
            }
    
            $user = Auth::user();
            return view('pages.cart', compact('cart', 'user', 'total'));            
        } catch (e) {
            \Log::error("Error fetching cart item :message",['message'=>e->getMessage()]);
            return redirect()->back()->with('error','Error fetching cart item');
        }

    }

    public function add(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:book,id',
        ]);
        $this->authorize('manageCartItem');
        $book = Book::findOrFail($request->book_id);
        if (!$book->is_sold){
            return response()->json(['success' => false, 'message' => 'Book is no longer being sold']);
        }
    
        if ($book->stock <= 0) {
            return response()->json(['success' => false, 'message' => 'Book must have stock greater than 0 to be added to cart']);
        }
    
        $cartItem = CartItem::where('user_id', Auth::id())
                            ->where('book_id', $book->id)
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
        try {
            $request->validate([
                'quantity' => 'required|min:0',
            ]);
            $this->authorize('manageCartItem');
            $cartItem = CartItem::findOrFail($id);
            $book = $cartItem->book;

            if ($request->quantity > $book->stock) {
                return response()->json(['success' => false, 'message' => 'Insufficient stock']);
            }

            $cartItem->update(['quantity' => $request->quantity]);

            return response()->json(['success' => true]);
        }catch (e) {
            return response()->json(['success' => false, 'message' => 'Error in updating cart']);
        }
    }

    public function remove($id)
    {
        try {
            $this->authorize('manageCartItem');
            $cartItem = CartItem::findOrFail($id);
            $cartItem->delete();
    
            return response()->json(['success' => true]);
        }catch (e) {
            return response()->json(['success' => false]);
        }
        
    }

    public function cartItemCount()
    {   
        $this->authorize('manageCartItem');
        $count = CartItem::where('user_id', Auth::id())->sum('quantity');
        return response()->json(['count' => $count]);
    }

    public function showPaymentForm(Request $request)
    {
        $this->authorize('manageCartItem');
        $request->validate([
            'address' => 'required|string',
            'zip_code' => 'required|string',
            'phone' => 'required|string',
        ]);

        $user = Auth::user();
        return view('pages.payment', [
            'address' => $request->address,
            'zip_code' => $request->zip_code,
            'phone' => $request->phone,
            'user' => $user,
        ]);
    }

    public function checkout(Request $request)
    {
        try{
            $request->validate([
                'payment_type' => 'required|string|in:Transfer,Card,MBWay',
                'iban' => 'nullable|string|required_if:payment_type,Transfer',
                'account_id' => 'nullable|string|required_if:payment_type,Transfer',
                'swift' => 'nullable|string|required_if:payment_type,Transfer',
                'card_number' => 'nullable|string|required_if:payment_type,Card',
                'phone' => 'nullable|string|required_if:payment_type,MBWay',
            ]);
            
                DB::transaction(function () use ($request) {
                    $userId = Auth::id();
                    $cartItems = CartItem::where('user_id', $userId)->with('book')->get();
            
                    if ($cartItems->isEmpty()) {
                        throw new \Exception('Your cart is empty.');
                    }
            
                    $totalAmount = 0;
                    foreach ($cartItems as $item) {
                        if ($item->book->stock < $item->quantity) {
                            throw new \Exception('Insufficient stock for book: ' . $item->book->title);
                        }
                        $discountedPrice = $item->book->discount 
                            ? $item->book->price * (1 - $item->book->discount->percentage / 100) 
                            : $item->book->price;
                        $totalAmount += $discountedPrice * $item->quantity;
                    }
            
                    $payment = Payment::create([
                        'payment_type' => $request->payment_type,
                        'iban' => $request->iban,
                        'account_id' => $request->account_id,
                        'swift' => $request->swift,
                        'card_number' => $request->card_number,
                        'phone' => $request->phone,
                    ]);
            
                    $order = Order::create([
                        'status' => 'Pending',
                        'created_at' => now(),
                        'address' => $request->address,
                        'zip_code' => $request->zip_code,
                        'phone' => $request->phone,
                        'amount' => $totalAmount,
                        'user_id' => $userId,
                        'payment_id' => $payment->id,
                    ]);
            
                    foreach ($cartItems as $item) {
                        $discountedPrice = $item->book->discount 
                            ? $item->book->price * (1 - $item->book->discount->percentage / 100) 
                            : $item->book->price;
            
                        $order->orderBooks()->create([
                            'book_id' => $item->book->id,
                            'quantity' => $item->quantity,
                            'book_price' => $discountedPrice,
                        ]);
            
                        $item->book->decrement('stock', $item->quantity);
                        $item->delete();
                    }
                });            
                return redirect()->route('cart.view')->with('success', 'Order placed successfully!');
        }catch (e) {
            return redirect()->route('cart.view')->with('error', 'Error Pacing Order!');
        }
    }
}