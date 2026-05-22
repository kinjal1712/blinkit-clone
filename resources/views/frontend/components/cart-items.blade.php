@php $total = 0; @endphp

{{-- Delivery info card --}}
<div class="cart-delivery-bar">
    <div class="cart-delivery-icon">
        <img src="https://cdn-icons-png.flaticon.com/512/3081/3081648.png"
             width="22" style="filter: invert(35%) sepia(80%) saturate(500%) hue-rotate(100deg);">
    </div>
    <div>
        <div class="cart-delivery-title">Delivery in 10 minutes</div>
        <div class="cart-delivery-sub">
            Shipment of {{ $cart?->items?->count() ?? 0 }} item(s)
        </div>
    </div>
</div>

@if($cart && $cart->items->count())

<div class="cart-items-list">
    @foreach($cart->items as $item)
    @php
        $price    = $item->variant->price ?? $item->product->price ?? 0;
        $subtotal = $price * $item->quantity;
        $total   += $subtotal;
    @endphp

    <div class="cart-item">

        <div class="cart-item-img-wrap">
            <img src="{{ asset('products/'.$item->product->image) }}" class="cart-item-img">
        </div>

        <div class="cart-item-body">
            <div class="cart-item-name">{{ $item->product->name }}</div>
            <div class="cart-item-meta">{{ $item->variant->label ?? 'Default' }}</div>
            <div class="cart-item-price">₹{{ $price }}</div>
            <form class="cart-update-form" data-url="{{ url('/cart/remove/'.$item->id) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="cart-remove-btn">
                    <i class="bi bi-trash3"></i> Remove
                </button>
            </form>
        </div>

        <div class="cart-item-stepper">
            <div class="cart-qty-box">
                <form class="cart-update-form" data-url="{{ url('/cart/decrease/'.$item->id) }}">
                    @csrf
                    <button type="submit" class="cart-qty-btn">−</button>
                </form>
                <span class="cart-qty-num">{{ $item->quantity }}</span>
                <form class="cart-update-form" data-url="{{ url('/cart/increase/'.$item->id) }}">
                    @csrf
                    <button type="submit" class="cart-qty-btn">+</button>
                </form>
            </div>
        </div>

    </div>
    @endforeach
</div>

@php
    $deliveryFee = 25;
    $handlingFee = 5;
    $grandTotal  = $total + $deliveryFee + $handlingFee;
@endphp

<div class="cart-bill">
    <div class="cart-bill-title">Bill details</div>
    <div class="cart-bill-row">
        <span class="d-flex align-items-center gap-2">
            <i class="bi bi-receipt" style="color:#888;font-size:13px;"></i>
            Items total
        </span>
        <span class="cart-bill-val">₹{{ $total }}</span>
    </div>
    <div class="cart-bill-row">
        <span class="d-flex align-items-center gap-2">
            <i class="bi bi-bicycle" style="color:#888;font-size:13px;"></i>
            Delivery charge
        </span>
        <span class="cart-bill-val">₹{{ $deliveryFee }}</span>
    </div>
    <div class="cart-bill-row">
        <span class="d-flex align-items-center gap-2">
            <i class="bi bi-bag-check" style="color:#888;font-size:13px;"></i>
            Handling charge
        </span>
        <span class="cart-bill-val">₹{{ $handlingFee }}</span>
    </div>
    <div class="cart-bill-divider"></div>
    <div class="cart-bill-row cart-bill-grand">
        <span>Grand Total</span>
        <span>₹{{ $grandTotal }}</span>
    </div>
</div>

@else

<div class="cart-empty">
    <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png"
         width="120" class="cart-empty-img">
    <h5 class="cart-empty-title">Your cart is empty</h5>
    <p class="cart-empty-sub">Add products to continue shopping</p>
</div>

@endif

@if($cart && $cart->items->count())
<div class="cart-checkout-footer">
    <div class="cart-checkout-total">
        <span class="cart-checkout-price">₹{{ $grandTotal }}</span>
        <span class="cart-checkout-label">TOTAL</span>
    </div>
    <a href="{{ route('checkout') }}" class="cart-checkout-btn text-decoration-none">
        Proceed To Checkout
        <i class="bi bi-chevron-right ms-2"></i>
    </a>
</div>
@endif