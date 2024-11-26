<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function cancel(Request $request, Order $order)
    {
        if (Auth::id() !== $order->user_id) {
            abort(403);
        }


        if ($order->status !== 'Delivered' && $order->status !== 'Cancelled') {
            $order->status = 'Cancelled';
            $order->save();

            // Optionally, restock items or notify the user
        }

        return redirect()->back()->with('success', 'Order has been cancelled.');
    }
}
