<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\CartItem;
use App\Models\Cart;
use App\Models\User;

class CartController extends Controller
{
    public function addToCart(Request $request,$id)
    {
        $quantity = $request->quantity ?? 1;
        $product = Product::findOrFail($id);
        $user=Auth::user();
        $variantId = $request->product_variant_id;
        $variant= $product->variants()->where('id',$variantId)->firstOrFail();
        if($variant->stock<1)
        {
            return response()->json([
                'success'=>false,
                'message'=>'Out of Stock'
            ]);
        }
        $cart=Cart::firstOrCreate([
            'user_id'=>$user->id
        ]);
        $cartItem=CartItem::where('cart_id',$cart->id)->where('product_id',$product->id)->where('product_variant_id',$variantId)
        ->first();
        if($cartItem)
        {
            if(($cartItem->quantity + $quantity)>$variant->stock)
            {
                return response()->json([
                    'success'=>false,
                    'message'=>'Only '.$variant->stock.'items available'
                ]);
            }  
            $cartItem->increment('quantity',$quantity);
            $cartItem->refresh();
        }
        else
        {
            $cartItem=CartItem::create([
                'cart_id'=>$cart->id,
                'product_id'=>$product->id,
                'product_variant_id'=>$variantId,
                'quantity'=>$quantity
            ]);
        }
        $cart= Cart::with('items.product','items.variant')->find($cart->id);
        return response()->json([
            'success'=>true,
            'message'=>'Product Added in cart',
            'cartCount'=>$cart->items()->sum('quantity'),
            'cartHtml'=>view('frontend.components.cart-items',['cart'=>$cart])->render(),
            'cartItemId'=>$cartItem->id,
        ]);

    }
    public function cart()
    {
        $user=Auth::user();

        $cart=Cart::with('items.product','items.variant')->where('user_id',$user->id)->first();

        return back();
    }
    public function increase($id)
    {
        $cartItem= CartItem::findOrFail($id);
        $variant=$cartItem->variant;
        if($cartItem->quantity >= $variant->stock )
        {
            return response()->json([
                'success'=>false,
                'message'=>'Only ' . $variant->stock . ' items are available'
            ]);
        }
        $cartItem->increment('quantity');
        $cartItem->refresh();
        $cart = Cart::with('items.product','items.variant')->find($cartItem->cart_id);

        return response()->json([
            'success'=>true,
            'quantity'=>$cartItem->quantity,
            'cartCount'=>$cart->items()->sum('quantity'),
            'cartHtml'=>view('frontend.components.cart-items',['cart'=>$cart])->render()
        ]);
    }
    public function decrease($id)
    {
        $cartItem = CartItem::findOrFail($id);

        $cart = Cart::with('items.product','items.variant')->find($cartItem->cart_id);
        $quantity=0;
        if($cartItem->quantity > 1)
        {
            $cartItem->decrement('quantity');
            $cartItem->refresh();
            $quantity=$cartItem->quantity;
        }   
        else
        {
            $cartItem->delete();
        }

        return response()->json([

            'success' => true,
            'quantity'=>$cartItem->quantity ?? 0,
            'cartCount' =>$cart->items()->sum('quantity'),
            'cartHtml' => view(
                'frontend.components.cart-items',
                [
                    'cart' => $cart
                ]
            )->render()

        ]);
    }
    public function remove($id)
    {
        $cartItem = CartItem::findOrFail($id);

        $cartId = $cartItem->cart_id;

        $cartItem->delete();

        $cart=Cart::find($cartId);

        $cart->load('items.product','items.variant');

        return response()->json([

            'success' => true,

            'cartCount' =>
            $cart->items()->sum('quantity'),

            'cartHtml' => view(
                'frontend.components.cart-items',
                [
                    'cart' => $cart
                ]
            )->render()

        ]);
    }
}
