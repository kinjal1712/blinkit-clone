<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coupon;

class CouponController extends Controller
{

    public function index()
    {
        $coupons=Coupon::latest()->get();
        return view('coupon.index',compact('coupons'));
    }
    public function store(Request $request)
    {
        Coupon::create([
            'code'=>strtoupper($request->code),
            'type'=>$request->type,
            'value'=>$request->value,
            'min_amount'=>$request->min_amount,
            'expiry_date'=>$request->expiry_date,
            'status'=>$request->status?1:0,
            'max_discount'=>$request->max_discount,
            'usage_limit'=>$request->usage_limit,
            'used_count'=>0,
            'first_order_only'=>$request->first_order_only?1:0
        ]);

        return redirect()->route('coupon.index');
    }
    public function applyCoupon(Request $request)
    {
        $coupon=Coupon::where('code',strtoupper($request->code))->first();
        if(!$coupon)
        {
            return response()->json([
                'success'=>false,
                'message'=>'Invalid Coupon'
            ]);
        }
        if(!$coupon->status)
        {
            return response()->json([
                'success'=>false,
                'message'=>'Coupon Inactive'
            ]);
        }
        if($coupon->expiry_date && now()->gt($coupon->expiry_date))
        {
            return response()->json([
                'success'=>false,
                'message'=>'Coupon Expired'
            ]);
        }

        $cart=auth()->user()->cart()->first();
        $cartTotal=0;
        foreach($cart->items as $item)
        {
            $price=$item->variant ? $item->variant->price:$item->product->price;
            $cartTotal+=$price*$item->quantity;
        }
        if($cartTotal < $coupon->min_amount)
        {
            return response()->json([
                'success'=>false,
                'message'=>'Minimum order amount is  ₹'.$coupon->min_amount
            ]);
        }

        $discount=0;

        if($coupon->type=="fixed")
        {
            $discount=$coupon->value;
        }
        else
        {
            $discount=($cartTotal * $coupon->value)/100;
            if($coupon->max_discount && $discount>$coupon->max_discount)
            {
                $discount=$coupon->max_discount;
            }
        }    
        session()->put([
            'coupon'=>[
                'code'=>$coupon->code,
                'discount'=>$discount
            ]
        ]);

        return response()->json([
            'success'=>true,
            'message'=>'Coupon Applied Successfully',
            'discount'=>$discount,
        ]);
    }

    public function removeCoupon()
    {
        session()->forget('coupon');

        return back();
    }
}
