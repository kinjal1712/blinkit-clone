<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Razorpay\Api\Api;
use App\Events\OrderStatusUpdated;
use App\Events\NewNotificationEvent;
use App\Notifications\OrderStatusNotification;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Cart::with(
            'items.product',
            'items.variant'
        )
        ->where('user_id', Auth::id())
        ->first();

        return view(
            'frontend.checkout',
            compact('cart')
        );
    }

    public function placeOrder(Request $request)
    {
        $cart = Cart::with(
            'items.product',
            'items.variant'
        )
        ->where('user_id', Auth::id())
        ->first();

        if(!$cart || $cart->items->count() == 0)
        {
            return back();
        }

        $total = 0;

        foreach($cart->items as $item)
        {
            $variant = $item->variant;

            if(
                $variant &&
                $variant->is_offer_active &&
                $variant->discounted_price
            ){
                $price = $variant->discounted_price;
            }
            else{
                $price = $variant->price ?? 0;
            }

            $total += $price * $item->quantity;
        }

        $deliveryFee = 25;
        $handlingFee = 5;

        $discount =
        session('coupon.discount',0);

        $grandTotal =
        $total +
        $deliveryFee +
        $handlingFee -
        $discount;

        $order = Order::create([

            'user_id' => Auth::id(),

            'total_amount' => $grandTotal,

            'coupon_code' =>
            session('coupon.code'),

            'coupon_discount' =>
            $discount,

            'status' => 'pending',

            'payment_method' => 'cod',

            'payment_status' => 'pending',

        ]);

        foreach($cart->items as $item)
        {
            $variant = $item->variant;

            if(
                $variant &&
                $variant->is_offer_active &&
                $variant->discounted_price
            ){
                $price = $variant->discounted_price;
            }
            else{
                $price = $variant->price ?? 0;
            }

            OrderItem::create([

                'order_id' => $order->id,

                'product_id' => $item->product_id,

                'product_variant_id' =>
                $item->product_variant_id,

                'quantity' => $item->quantity,

                'price' => $price

            ]);
        }

        $cart->items()->delete();

        session()->forget('coupon');

        return response()->json([
            'success' => true
        ]);
    }

    public function myOrders()
    {
        $orders = Order::with(
            'items.product',
            'items.variant'
        )
        ->where('user_id', Auth::id())
        ->latest()
        ->paginate(4);

        return view(
            'frontend.my-orders',
            compact('orders')
        );
    }

    public function adminOrders()
    {
        $orders = Order::with(
            'user',
            'items.product',
            'items.variant'
        )

        ->when(request('search'), function($query){

            $query->where(function($q){

                $q->where(
                    'id',
                    request('search')
                )

                ->orWhereHas('user',
                function($user){

                    $user->where(
                        'name',
                        'like',
                        '%'.request('search').'%'
                    );

                });

            });

        })

        ->when(request('status'),
        function($query){

            $query->where(
                'status',
                request('status')
            );

        })

        ->latest()

        ->paginate(10);

        return view(
            'orders.index',
            compact('orders')
        );
    }

    public function updateOrderStatus(
        Request $request,
        $id
    )
    {
        $order = Order::findOrFail($id);

        $order->status = $request->status;

        $order->save();

        $order->user->notify(
            new OrderStatusNotification($order)
        );

        $notification =
        $order->user
        ->notifications()
        ->latest()
        ->first();

        event(
            new NewNotificationEvent(
                $notification,
                $order->user_id
            )
        );

        event(
            new OrderStatusUpdated($order)
        );

        return back()->with(
            'success',
            'Order Status Updated'
        );
    }

    public function createOrder(Request $request)
    {
        $user = Auth::user();

        $cart = Cart::with(
            'items.product',
            'items.variant'
        )
        ->where('user_id', $user->id)
        ->first();

        if(!$cart || $cart->items->count() == 0)
        {
            return response()->json([
                'success' => false,
                'message' => 'Cart Empty'
            ]);
        }

        $total = 0;

        foreach($cart->items as $item)
        {
            $variant = $item->variant;

            if(
                $variant &&
                $variant->is_offer_active &&
                $variant->discounted_price
            ){
                $price = $variant->discounted_price;
            }
            else{
                $price = $variant->price ?? 0;
            }

            $total +=
            $price * $item->quantity;
        }

        $deliveryFee = 25;
        $handlingFee = 5;

        $discount =
        session('coupon.discount',0);

        $grandTotal =
        $total +
        $deliveryFee +
        $handlingFee -
        $discount;

        $api = new Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );

        $razorpayOrder =
        $api->order->create([

            'receipt' =>
            'order_'.$cart->id,

            'amount' =>
            $grandTotal * 100,

            'currency' => 'INR'

        ]);

        return response()->json([

            'success' => true,

            'key' =>
            config('services.razorpay.key'),

            'order_id' =>
            $razorpayOrder['id'],

            'name' => $user->name,

            'email' => $user->email,

            'amount' =>
            $razorpayOrder['amount'],

            'contact' =>
            $user->phone ?? '9999999999'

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

                'razorpay_order_id' =>
                $request->razorpay_order_id,

                'razorpay_payment_id' =>
                $request->razorpay_payment_id,

                'razorpay_signature' =>
                $request->razorpay_signature,

            ];

            $api->utility
            ->verifyPaymentSignature(
                $attributes
            );

            $user = Auth::user();

            $cart = Cart::with(
                'items.product',
                'items.variant'
            )
            ->where('user_id', $user->id)
            ->first();

            $total = 0;

            foreach($cart->items as $item)
            {
                $variant = $item->variant;

                if(
                    $variant &&
                    $variant->is_offer_active &&
                    $variant->discounted_price
                ){
                    $price =
                    $variant->discounted_price;
                }
                else{
                    $price =
                    $variant->price ?? 0;
                }

                $total +=
                $price * $item->quantity;
            }

            $deliveryFee = 25;
            $handlingFee = 5;

            $discount =
            session('coupon.discount',0);

            $grandTotal =
            $total +
            $deliveryFee +
            $handlingFee -
            $discount;

            $order = Order::create([

                'user_id' => $user->id,

                'total_amount' => $grandTotal,

                'coupon_code' =>
                session('coupon.code'),

                'coupon_discount' =>
                $discount,

                'status' => 'pending',

                'payment_method' => 'razorpay',

                'payment_status' => 'paid',

                'payment_id' =>
                $request->razorpay_payment_id,

            ]);

            foreach($cart->items as $item)
            {
                $variant = $item->variant;

                if(
                    $variant &&
                    $variant->is_offer_active &&
                    $variant->discounted_price
                ){
                    $price =
                    $variant->discounted_price;
                }
                else{
                    $price =
                    $variant->price ?? 0;
                }

                OrderItem::create([

                    'order_id' => $order->id,

                    'product_id' =>
                    $item->product_id,

                    'product_variant_id' =>
                    $item->product_variant_id,

                    'quantity' =>
                    $item->quantity,

                    'price' => $price,

                ]);
            }

            $cart->items()->delete();

            session()->forget('coupon');

            return response()->json([
                'success' => true
            ]);

        }
        catch (\Exception $e)
        {
            return response()->json([

                'success' => false,

                'message' =>
                $e->getMessage()

            ]);
        }
    }

    public function orderDetails($id)
    {
        $order = Order::with([

            'items.product',
            'items.variant'

        ])
        ->where('user_id', auth()->id())
        ->findOrFail($id);

        return view(
            'frontend.order-details',
            compact('order')
        );
    }

    public function showAdminOrder($id)
    {
        $order = Order::with([

            'user',
            'items.product',
            'items.variant'

        ])->findOrFail($id);

        return view(
            'orders.show',
            compact('order')
        );
    }

    public function autoUpdateStatus(
        Request $request,
        Order $order
    )
    {
        $order->update([
            'status' => $request->status
        ]);

        event(
            new OrderStatusUpdated($order)
        );

        return response()->json([
            'success' => true
        ]);
    }

    public function markDelivered(Order $order)
    {
        $order->update([
            'status' => 'delivered'
        ]);

        event(
            new OrderStatusUpdated($order)
        );

        return response()->json([
            'success' => true
        ]);
    }
}
