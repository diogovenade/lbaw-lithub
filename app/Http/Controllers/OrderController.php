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
            DB::beginTransaction();
        
            $newStatus = $request->orderStatus;
            $order = Order::findOrFail($request->orderId);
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

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
        return redirect()->route('activeOrders.list',['id'=>$order->user->id]);
    }
    
}