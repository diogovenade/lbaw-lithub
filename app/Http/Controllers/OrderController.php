<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Policies\OrderPolicy;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function list($id) {
        $this->authorize('list',$id,OrderPolicy::class);
        $desiredUser = User::findOrFail($id);
        $orders = Order::activeOrders(intval($id));

        foreach ($orders as $order) {
            $total = 0;
            foreach ($order->order_Books as $orderBook) {
                $total += $orderBook->quantity * $orderBook->book_price;
            }
            $order->total = $total;
        } 

        return view('pages.currentOrdersAdmin',compact('orders','desiredUser'));
    }

    public function cancel(Request $request, Order $order) {
        if (Auth::id() !== $order->user_id) {
            abort(403);
        }

        if ($order->status !== 'Delivered' && $order->status !== 'Cancelled') {
            DB::transaction(function () use ($order) {
                foreach ($order->orderBooks as $orderBook) {
                    $orderBook->book->increment('stock', $orderBook->quantity);
                }

                $order->status = 'Cancelled';
                $order->save();
            });

            return redirect()->back()->with('success', 'Order has been cancelled.');
        }

        return redirect()->back()->with('error', 'Order cannot be cancelled.');
    }

    public function updateActive(Request $request) {
        if (!Auth::user()->is_admin)
        {
            return redirect('/');
        }
        try {
        
            $newStatus = $request->orderStatus;
            $order = Order::findOrFail($request->orderId);
            if ($newStatus !== $order->status)
            {
            DB::beginTransaction();
            $order->status = $newStatus;
            if ($newStatus === 'Pending')
            {
                $order->shipping_date = NULL;
                $order->updated_at = now();
            }
            else if ($newStatus === 'Shipped')
            {
                $order->shipping_date = now();
                $order->updated_at = now();
            }
            else if ($newStatus === 'Delivered')
            {
                $order->updated_at = now();
                $order->delivery_date = now();
            }
            else if ($newStatus === 'Cancelled')
            {
                $order->updated_at = now();
            }
            $order->save();
        
            DB::commit();
            }
            if ($request->ajax()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Order status updated successfully',
                ]);
            }
            return redirect()->route('activeOrders.list',['id'=>$order->user->id])->with('success', 'Order status updated successfully');;

        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'An error occurred while updating the order status',
                    'error' => $e->getMessage()
                ], 500);
            }
    
            return redirect()->back()->with('error', 'An error occurred while updating the order status');
        }
    }
}