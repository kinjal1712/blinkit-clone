@php
    $cart = auth()->user()?->cart;
@endphp

<div class="offcanvas offcanvas-end cart-drawer"
     tabindex="-1"
     id="cartDrawer"
     style="width:430px;">

    <div class="cart-drawer-header">
        <div>
            <h4 class="cart-drawer-title">Your Cart</h4>
            <span class="cart-drawer-subtitle">
                <i class="bi bi-lightning-charge-fill text-success me-1" style="font-size:11px;"></i>
                Delivery in 10 minutes
            </span>
        </div>
        <button type="button" class="cart-close-btn" data-bs-dismiss="offcanvas">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="offcanvas-body p-0 cart-offcanvas-body" id="cartDrawerContent">
        @include('frontend.components.cart-items', ['cart' => $cart])
    </div>

</div>