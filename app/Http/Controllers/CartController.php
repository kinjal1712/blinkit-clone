<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;

class CartController extends Controller
{
    public function addToCart(Request $request, $id)
    {
        if(!Auth::check())
        {
            return response()->json([
                'success' => false,
                'login' => true,
                'message' => 'Please login first'
            ]);
        }

        $product = Product::findOrFail($id);

        $user = Auth::user();

        $quantity = $request->quantity ?? 1;

        $variantId = $request->product_variant_id;

        $variant = $product->variants()
                    ->where('id', $variantId)
                    ->firstOrFail();

        if($variant->stock < 1)
        {
            return response()->json([
                'success' => false,
                'message' => 'Out Of Stock'
            ]);
        }

        $cart = Cart::firstOrCreate([
            'user_id' => $user->id
        ]);

        $cartItem = CartItem::where('cart_id', $cart->id)
                    ->where('product_id', $product->id)
                    ->where('product_variant_id', $variantId)
                    ->first();

        if($cartItem)
        {
            if(($cartItem->quantity + $quantity) > $variant->stock)
            {
                return response()->json([
                    'success' => false,
                    'message' => 'Only '.$variant->stock.' items available'
                ]);
            }

            $cartItem->increment('quantity', $quantity);

            $cartItem->refresh();
        }
        else
        {
            $cartItem = CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'product_variant_id' => $variantId,
                'quantity' => $quantity
            ]);
        }

        $cart = Cart::with(
                    'items.product',
                    'items.variant'
                )->find($cart->id);

        return response()->json([
            'success' => true,
            'message' => 'Product Added To Cart',
            'cartCount' => $cart->items()->sum('quantity'),
            'cartHtml' => view(
                'frontend.components.cart-items',
                [
                    'cart' => $cart
                ]
            )->render(),
            'cartItemId' => $cartItem->id,
        ]);
    }

    public function cart()
    {
        if(!Auth::check())
        {
            return back();
        }

        $cart = Cart::with(
                    'items.product',
                    'items.variant'
                )
                ->where('user_id', Auth::id())
                ->first();

        return back();
    }

    public function increase($id)
    {
        $cartItem = CartItem::findOrFail($id);

        $variant = $cartItem->variant;

        if($cartItem->quantity >= $variant->stock)
        {
            return response()->json([
                'success' => false,
                'message' => 'Only '.$variant->stock.' items available'
            ]);
        }

        $cartItem->increment('quantity');

        $cartItem->refresh();

        $cart = Cart::with(
                    'items.product',
                    'items.variant'
                )->find($cartItem->cart_id);

        return response()->json([
            'success' => true,
            'quantity' => $cartItem->quantity,
            'cartCount' => $cart->items()->sum('quantity'),
            'cartHtml' => view(
                'frontend.components.cart-items',
                [
                    'cart' => $cart
                ]
            )->render()
        ]);
    }

    public function decrease($id)
    {
        $cartItem = CartItem::findOrFail($id);

        $cart = Cart::with(
                    'items.product',
                    'items.variant'
                )->find($cartItem->cart_id);

        if($cartItem->quantity > 1)
        {
            $cartItem->decrement('quantity');

            $cartItem->refresh();
        }
        else
        {
            $cartItem->delete();
        }

        $cart->refresh();

        $cart->load(
            'items.product',
            'items.variant'
        );

        return response()->json([
            'success' => true,
            'quantity' => $cartItem->quantity ?? 0,
            'cartCount' => $cart->items()->sum('quantity'),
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

        $cart = Cart::with(
                    'items.product',
                    'items.variant'
                )->find($cartId);

        return response()->json([
            'success' => true,
            'cartCount' => $cart->items()->sum('quantity'),
            'cartHtml' => view(
                'frontend.components.cart-items',
                [
                    'cart' => $cart
                ]
            )->render()
        ]);
    }

    public function sidebarContent()
    {
        $cart = auth()->user()->cart;

        return view(
            'frontend.components.cart-items',
            compact('cart')
        )->render();
    }
}