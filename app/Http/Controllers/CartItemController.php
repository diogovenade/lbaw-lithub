<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CartItemController extends Controller
{
    public function view() {

        $cart = CartItem::where('user_id', Auth::id())->with('book')->get();
        return view('pages.cart', compact('cart'));
    }
}
