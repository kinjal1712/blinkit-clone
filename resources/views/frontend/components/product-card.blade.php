@php

$firstVariant = $product->variants->first();
$isOutOfStock=!$firstVariant || $firstVariant->stock<=0;

@endphp
<div class="product-card {{$isOutOfStock ? 'out-stock-card' : '' }}"
    data-product="{{ $product->id }}" data-variant="{{ $firstVariant?->id }}">

    <div class="product-image-wrapper">
        @if($firstVariant && $firstVariant->is_offer_active)
            <div class="product-offer-badge">
                {{ intval($firstVariant->discount_percentage) }}% OFF
            </div>
        @endif

        @if($isOutOfStock)
        <div class="out-stock-overlay-badge">
            Out Of stock
        </div>
        @endif

        <a href="{{ route('product.details',$product->slug) }}"
           class="text-decoration-none text-dark">

            <img src="{{ asset('products/'.$product->image) }}"
                 class="product-image"
                 alt="{{ $product->name }}">

        </a>

    </div>

    <div class="product-content">

        <div class="delivery-time-tag">
            <i class="bi bi-lightning-charge-fill"></i>
            10 MINS
        </div>

        <h6 class="product-name">
            {{ $product->name }}
        </h6>

        <div class="product-qty">
            1 kg
        </div>

        <div class="product-footer">

            <div class="product-price-wrap">

                @if($firstVariant && $firstVariant->is_offer_active)

                    <div class="product-discount-price">

                        ₹{{ $firstVariant->discounted_price }}

                    </div>

                    <div class="product-original-price">

                        ₹{{ $firstVariant->price }}

                    </div>

                @else

                    <div class="product-discount-price">

                        ₹{{ $firstVariant?->price }}

                    </div>

                @endif

            </div>

           <div class="cart-action">

        @if($isOutOfStock)

            <button type="button"
                    class="blinkit-out-stock-btn"
                    disabled>

                SOLD OUT

            </button>

        @else

            @php
                $cartQty = 0;

                if(auth()->check())
                {
                    $cart = auth()->user()
                        ->cart;

                    if($cart)
                    {
                        $cartItem = $cart->items
                            ->where('product_id',$product->id)
                            ->where('product_variant_id',$firstVariant?->id)
                            ->first();

                        $cartQty = $cartItem?->quantity ?? 0;
                    }
                }
            @endphp

            @if($cartQty > 0)

                <div class="blinkit-stepper small-qty-box"      
                data-cart-item="{{ $cartItem->id }}"
                data-product="{{ $product->id }}"
                data-variant-id="{{ $firstVariant?->id }}"
                data-stock="{{ $firstVariant?->stock }}">

                    <button type="button"
                            class="qty-btn qty-decrease">
                        -

                    </button>

                    <span class="qty-count">

                        {{ $cartQty }}

                    </span>

                        <button type="button"
                                class="qty-btn qty-increase">
                            +

                        </button>

                    </div>

                @else

                @auth

                    <button type="button"
                            class="blinkit-add-btn add-btn-main"
                            data-product="{{ $product->id }}"
                            data-variant="{{ $firstVariant?->id }}">

                        ADD

                    </button>

                @else

                <a href="{{ route('login') }}"
                class="add-btn-main d-flex align-items-center justify-content-center text-decoration-none">

                    ADD

                </a>

                @endauth

            @endif

        @endif

    </div>

        </div>

    </div>

</div>