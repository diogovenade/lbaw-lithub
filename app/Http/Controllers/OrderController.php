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
        try {
            $this->authorize('CancelOrder',$order);
            if ($order->status !== 'Delivered' && $order->status !== 'Cancelled') {
                DB::transaction(function () use ($order) {
                    $order->updated_at = now();
                    foreach ($order->orderBooks as $orderBook) {
                        $orderBook->book->increment('stock', $orderBook->quantity);
                    }

                    $order->status = 'Cancelled';
                    $order->save();
                });

                return redirect()->back()->with('success', 'Order has been cancelled.');
            }
        }catch (e){
            \Log::error("Order could not be cancelled", ['message'=> e->getMessage()]);
            return redirect()->back()->with('error', 'Order could not be cancelled.');
        }
    }

    public function updateActive(Request $request) {
        try {
            $request->validate([
                'orderStatus' => 'required|in:Pending,Shipped,Delivered,Cancelled',
                'orderId' => 'required|exists:orders,id',

            ]);
            $this->authorize('adminOrderSearch');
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
                $this->cancel($request,$order);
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
            return redirect()->route('activeOrders.list',['id'=>$order->user])->with('success', 'Order status updated successfully');;

        } catch (\Exception $e) {
            \Log::error("message" [$e->getMessage()]);
            DB::rollBack();
            if ($request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'An error occurred while updating the order status',
                    'error' => $e->getMessage()
                ], 500);
            }
            
            return redirect()->route('activeOrders.list',['id'=>$order->user])->with('error', 'An error occurred while updating the order status');
        }
    }
}