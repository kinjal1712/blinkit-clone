<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Session;
use App\Events\OrderStatusUpdated;
use App\Events\NewNotificationEvent;
use App\Notifications\OrderStatusNotification;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart=Cart::with(
            'items.product',
            'items.variant'
        )->where('user_id',Auth::id())->first();

        return view('frontend.checkout',compact('cart'));
    }

    public function placeOrder(Request $request)
    {
        $cart=Cart::with('items.product','items.variant')->where('user_id',Auth::id())->first();
        if(!$cart || $cart->items->count()==0)
        {
            return back();
        }
        $total=0;
        foreach($cart->items as $item)
        {
            $price=$item->variant ? $item->variant->price:$item->product->price;

            $total+=$price*$item->quantity;
        }
        $order=Order::create([
            'user_id'=>Auth::id(),
            'total_amount'=>$total,
            'status'=>'pending',
            'payment_method'=>'cod',
            'payment_status'=>'pending',
        ]);
        foreach($cart->items as $item)
        {
            $price=$item->variant ? $item->variant->price:$item->product->price;

            OrderItem::create([
                'order_id'=>$order->id,
                'product_id'=>$item->product_id,
                'product_variant_id'=>$item->product_variant_id,
                'quantity'=>$item->quantity,
                'price'=>$price
            ]);
        }
        $cart->items()->delete();   

        return redirect('/')->with('success','order placed successfully');
    }

    public function myOrders()
    {
        $orders=Order::with('items.product','items.variant')->where('user_id',Auth::id())->latest()->paginate(4);
        return view('frontend.my-orders',compact('orders'));
    }

    public function adminOrders()
    {
        $orders=Order::with('user','items.product','items.variant')->latest()->get();

        return view('orders.index',compact('orders'));
    }

    public function updateOrderStatus(Request $request,$id)
    {
        $orders=Order::findOrFail($id);
        $orders->status=$request->status;
        $orders->save();
        $orders->user->notify(new OrderStatusNotification($orders));
        $notification=$orders->user->notifications()->latest()->first();
        event(new NewNotificationEvent($notification,$orders->user_id));
        event(new OrderStatusUpdated($orders));
        return back()->with('success','Order Status updated');
    }

    public function createOrder(Request $request)
    {
        $user=Auth::user();
        $cart=Cart::with('items.product','items.variant')->where('user_id',$user->id)->first();

        if(!$cart || $cart->items->count()==0)
        {
            return response()->json([
                'success'=>false,
                'message'=>'Cart Empty'
            ]);
        }
        $total=0;
        foreach($cart->items as $item)
        {
            $total +=$item->variant->price * $item->quantity;
        }
        $api=new Api(config('services.razorpay.key'),config('services.razorpay.secret'));

        $razorpayOrder=$api->order->create([
            'receipt'=>'order_'.$cart->id,
            'amount'=>$total*100,
            'currency'=>'INR'
        ]);
        return response()->json([
            'success'=>true,
            'key'=>config('services.razorpay.key'),
            'order_id'=>$razorpayOrder['id'],
            'name'=>$user->name,
            'email'=>$user->email,
            'amount'=>$razorpayOrder['amount'],
            'contact'=>$user->phone ?? '9999999999'
        ]);
    }

    public function verifyPayment(Request $request)
    {
        $api = new Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );

        try {
            $attributes = [
                'razorpay_order_id'  => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
            ];

            $api->utility->verifyPaymentSignature($attributes);

            // SAVE ORDER
            $user = Auth::user();
            $cart = Cart::with('items.product', 'items.variant')
                        ->where('user_id', $user->id)->first();

            $total = 0;
            foreach ($cart->items as $item) {
                $price  = $item->variant ? $item->variant->price : $item->product->price;
                $total += $price * $item->quantity;
            }

            $order = Order::create([
                'user_id'        => $user->id,
                'total_amount'   => $total,
                'status'         => 'pending',
                'payment_method' => 'razorpay',
                'payment_status' => 'paid',
                'payment_id'=>$request->razorpay_payment_id,
            ]);

            foreach ($cart->items as $item) {
                $price = $item->variant ? $item->variant->price : $item->product->price;
                OrderItem::create([
                    'order_id'           => $order->id,
                    'product_id'         => $item->product_id,
                    'product_variant_id' => $item->product_variant_id,
                    'quantity'           => $item->quantity,
                    'price'              => $price,
                ]);
            }

            // CLEAR CART
            $cart->items()->delete();

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function orderDetails($id)
    {
        $orders=Order::with([
            'items.product',
            'items.variant'
        ])->where('user_id',auth()->id())->findOrFail($id);
        return view('frontend.order-details',[
            'order'=>$orders
        ]);
    }

    public function showAdminOrder($id)
    {
        $order=Order::with([
            'user',
            'items.product',
            'items.variant'
        ])->findOrFail($id);

        return view('orders.show',compact('order'));
    }
}
