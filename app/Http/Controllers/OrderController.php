<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function list($id) {
        if(!Auth::check()) {
            return redirect('/');

        }else{
            $user = Auth::user();
            if (!(($user->is_admin) || ((strval($user->id) === $id))))
            {
                return redirect('/');
            }
            $desiredUser = User::findOrFail($id);
            $orders = Order::activeOrders(intval($id));
            if ($user->is_admin)
            {
                return view('pages.currentOrdersAdmin',compact('orders','desiredUser'));

            }else{
                return redirect('/');
            }

        }
    }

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

    public function updateActive(Request $request) {
        if (!Auth::user()->is_admin)
        {
            return redirect('/');
        }
        try {
            DB::beginTransaction();
        
            // Your database operations go here.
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
        
            // Commit the transaction if everything is fine.
            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
        return redirect()->route('activeOrders.list',['id'=>$order->user->id]);
    }
    
}