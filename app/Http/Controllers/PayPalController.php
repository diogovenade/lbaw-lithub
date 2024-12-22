<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PayPalController extends Controller
{
    public function createPayment(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:255',
            'zip_code' => 'required|string|max:10',
            'city' => 'required|string|max:100',
            'country_code' => 'required|string|max:2',
            'phone' => 'required|string|max:15',
        ]);

        $paypal = new PayPalClient;
        $paypal->setApiCredentials(config('paypal'));
        $token = $paypal->getAccessToken();
        $paypal->setAccessToken($token);

        $cartItems = CartItem::where('user_id', Auth::id())->with('book')->get();
        $totalAmount = round($cartItems->sum(function ($item) {
            $discountedPrice = $item->book->discount 
                ? $item->book->price * (1 - $item->book->discount->percentage / 100) 
                : $item->book->price;
            return $discountedPrice * $item->quantity;
        }), 2);

        session([
            'address' => $request->address,
            'zip_code' => $request->zip_code,
            'city' => $request->city,
            'country_code' => $request->country_code,
            'phone' => $request->phone,
        ]);

        $response = $paypal->createOrder([
            "intent" => "CAPTURE",
            "purchase_units" => [
                [
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => $totalAmount
                    ],
                    "shipping" => [
                        "address" => [
                            "address_line_1" => $request->address,
                            "postal_code" => $request->zip_code,
                            "admin_area_2" => $request->city,
                            "country_code" => $request->country_code
                        ]
                    ]
                ]
            ],
            "application_context" => [
                "cancel_url" => route('cart.paypal.cancel'),
                "return_url" => route('cart.paypal.success'),
                "shipping_preference" => "SET_PROVIDED_ADDRESS"
            ]
        ]);

        if (isset($response['id']) && $response['id'] != null) {
            foreach ($response['links'] as $link) {
                if ($link['rel'] === 'approve') {
                    return redirect()->away($link['href']);
                }
            }
        }

        Log::error('PayPal response error', ['response' => $response]);

        return redirect()->route('cart.view')->with('error', 'Something went wrong.');
    }

    public function executePayment(Request $request)
    {
        $paypal = new PayPalClient;
        $paypal->setApiCredentials(config('paypal'));
        $token = $paypal->getAccessToken();
        $paypal->setAccessToken($token);

        $response = $paypal->capturePaymentOrder($request->token);

        if (isset($response['status']) && $response['status'] == 'COMPLETED') {
            try {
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
    
                    $address = session('address');
                    $zip_code = session('zip_code');
                    $phone = session('phone');
    
                    $payment = Payment::create([
                        'transaction_id' => Str::random(13),
                    ]);
    
                    $order = Order::create([
                        'status' => 'Pending',
                        'created_at' => now(),
                        'address' => $address,
                        'zip_code' => $zip_code,
                        'phone' => $phone,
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
            } catch (\Exception $e) {
                return redirect()->route('cart.view')->with('error', 'Payment failed. Please try again.');
            }

            return redirect()->route('cart.view')->with('success', 'Order placed successfully!');
        }

        return redirect()->route('cart.view')->with('error', 'Payment failed. Please try again.');
    }

    public function cancelPayment()
    {
        return redirect()->route('cart.view')->with('error', 'Payment was cancelled.');
    }
}