<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coupon;

class CouponController extends Controller
{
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

        $cartTotal=auth()->user()
        ->cart->items->sum(function($item){
            $price=$item->variant ? $item->variant->price : $item->product->price;

            return $item->quantity*$price;
        });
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
        }    

        session([
            'coupon_id'=>$coupon->id,
            'discount'=>$discount
        ]);

        return response()->json([
            'success'=>true,
            'message'=>'Coupon Applied Successfully',
            'discount'=>$discount,
        ]);
    }
}
