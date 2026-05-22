@extends('layouts.frontend')

@section('content')
@php
    $total = 0;
    $deliveryFee = 25;
    $handlingFee = 5;
@endphp

<div class="checkout-layout">

    {{-- LEFT SIDE --}}
    <div class="checkout-left">

        {{-- ADDRESS --}}
        @php
            $address = auth()->user()?->addresses()->where('is_default',1)->first();
        @endphp

        <div class="checkout-main-card mb-4">

            <div class="checkout-card-head">

                <div>

                    <div class="checkout-card-title">
                        Delivery Address
                    </div>

                    <div class="checkout-card-subtitle">
                        Delivering to selected location
                    </div>

                </div>

                <button class="change-address-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#addressModal">

                    Change

                </button>

            </div>

            @if($address)

            <div class="selected-address-box">

                <div class="selected-address-badge">

                    {{ strtoupper($address->type) }}

                </div>

                <div class="selected-address-name">

                    {{ $address->name }}

                </div>

                <div class="selected-address-phone">

                    {{ $address->phone }}

                </div>

                <div class="selected-address-text">

                    {{ $address->address }}

                </div>

                <div class="selected-address-city">

                    {{ $address->city }},
                    {{ $address->state }}
                    -
                    {{ $address->pincode }}

                </div>

            </div>

            @else

            <div class="alert alert-warning mb-0">
                No address selected.
            </div>

            @endif

        </div>

        {{-- PAYMENT --}}
        <div class="checkout-main-card">

            <div class="checkout-card-title mb-4">
                Payment Method
            </div>

            <label class="modern-payment-option active">

                <input type="radio"
                       name="payment_method"
                       value="razorpay"
                       checked>

                <div class="payment-left">

                    <div class="modern-payment-icon payment-online-icon">

                        <i class="bi bi-credit-card-fill"></i>

                    </div>

                    <div>

                        <div class="modern-payment-name">

                            Pay Online

                        </div>

                        <div class="modern-payment-sub">

                            UPI, Cards, Netbanking

                        </div>

                    </div>

                </div>

                <i class="bi bi-check-circle-fill payment-check-icon"></i>

            </label>

            <label class="modern-payment-option mt-3">

                <input type="radio"
                       name="payment_method"
                       value="cod">

                <div class="payment-left">

                    <div class="modern-payment-icon payment-cod-icon">

                        <i class="bi bi-cash"></i>

                    </div>

                    <div>

                        <div class="modern-payment-name">

                            Cash on Delivery

                        </div>

                        <div class="modern-payment-sub">

                            Pay after delivery

                        </div>

                    </div>

                </div>

                <i class="bi bi-circle payment-check-icon"></i>

            </label>

        </div>

            <div class="coupon-box">
                <input type="text" id="couponCode" class="form-control" placeholder="Enter Coupon Code">
                <button type="button" id="applyCouponBtn" class="btn btn-success">
                    Apply
                </button>
            </div>
        
            <div id="couponMessage"></div>

    </div>

    {{-- RIGHT SIDE --}}
    <div class="checkout-right">

        <div class="checkout-sticky">

            {{-- ORDER SUMMARY --}}
            <div class="checkout-main-card mb-4">

                <div class="checkout-card-title mb-4">
                    Order Summary
                </div>

                @foreach($cart->items as $item)

                @php
                    $price    = $item->variant ? $item->variant->price : $item->product->price;
                    $subtotal = $price * $item->quantity;
                    $total   += $subtotal;
                @endphp

                <div class="modern-order-item">

                    <div class="modern-order-left">

                        <img src="{{ asset('products/'.$item->product->image) }}"
                             class="modern-order-image">

                        <div>

                            <div class="modern-order-name">

                                {{ $item->product->name }}

                            </div>

                            <div class="modern-order-meta">

                                {{ $item->variant?->label ?? 'Default' }}

                            </div>

                        </div>

                    </div>

                    <div class="modern-order-right">

                        <div class="modern-order-qty">

                            {{ $item->quantity }} × ₹{{ $price }}

                        </div>

                        <div class="modern-order-total">

                            ₹{{ $subtotal }}

                        </div>

                    </div>

                </div>

                @endforeach

            </div>



            @php
                $discount=session('discount',0);
                $grandTotal = $total + $deliveryFee + $handlingFee - $discount;
            @endphp

            {{-- BILL DETAILS --}}
            <div class="checkout-main-card mb-4">

                <div class="checkout-card-title mb-4">
                    Bill Details
                </div>

                <div class="modern-bill-row">

                    <span>Items Total</span>

                    <span>₹{{ $total }}</span>

                </div>

                <div class="modern-bill-row">

                    <span>Delivery Charge</span>

                    <span>₹{{ $deliveryFee }}</span>

                </div>

                <div class="modern-bill-row">

                    <span>Handling Charge</span>

                    <span>₹{{ $handlingFee }}</span>

                </div>

                @if(session('discount'))
                    <div class="bill-row text-success">
                        <span>Coupon Discount</span>
                        <span> -₹{{ session('discount') }}
                        </span>
                    </div>
                @endif
                <div class="modern-bill-divider">
                    
                </div>

                <div class="modern-bill-row modern-bill-total">

                    <span>Grand Total</span>

                    <span>₹{{ $grandTotal }}</span>

                </div>
            </div>

            {{-- PAY BUTTON --}}
            <button class="modern-pay-btn"
                    id="checkoutBtn">

                <div>

                    <div class="modern-pay-price">

                        ₹{{ $grandTotal }}

                    </div>

                    <div class="modern-pay-label">

                        TOTAL

                    </div>

                </div>

                <div class="modern-pay-text">

                    Pay Now

                    <i class="bi bi-chevron-right ms-1"></i>

                </div>

            </button>

        </div>

    </div>

</div>

@endsection

@section('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
// Payment method toggle UI
document.querySelectorAll('input[name="payment_method"]').forEach(radio => {

    radio.addEventListener('change', function() {

        const btntext=document.querySelector('.modern-pay-text');
        if(this.value=='cod')
        {
            btntext.innerHTML=`Place Order <i class="bi bi-chevron-right ms-1"></i>`;
        }
        else
        {
            btntext.innerHTML=`Pay Now <i class="bi bi-chevron-right ms-1"></i>`;
        }

        document.querySelectorAll('.modern-payment-option')
        .forEach(opt => {

            opt.classList.remove('active');

            opt.querySelector('.payment-check-icon')
            .className =
            'bi bi-circle payment-check-icon';

        });

        this.closest('.modern-payment-option')
        .classList.add('active');

        this.closest('.modern-payment-option')
        .querySelector('.payment-check-icon')
        .className =
        'bi bi-check-circle-fill payment-check-icon';

    });

});
function showSuccess() {

    const overlay = document.getElementById('successOverlay');

    if (overlay) {

        overlay.style.display = 'flex';

    } else {    

        window.location.href = "/my-orders";

    }

}

document.getElementById('checkoutBtn').addEventListener('click', async function(e) {
    e.preventDefault();

    const method = document.querySelector('input[name="payment_method"]:checked').value;
    const btn = this;
    btn.disabled = true;
    btn.querySelector('.modern-pay-text').innerHTML = 
    `<span class="spinner-border spinner-border-sm me-2"></span> Processing...`;
    btn.style.opacity = '.8';
    btn.style.pointerEvents = 'none';

    // COD
    if (method === 'cod') {
        const res = await fetch('{{ route("place.order") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        });
        const data = await res.json();
        if (data.success) {
            window.location.href = "/my-orders";
        } else {
            alert(data.message ?? 'Something went wrong');
            btn.disabled = false;
            btn.querySelector('.modern-pay-text').innerHTML = `Pay Now <i class="bi bi-chevron-right ms-1"></i>`;
        }
        return;
    }

    // Razorpay
    const response = await fetch('/razorpay/order', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    });

    const data = await response.json();

    if (!data.success) {
        alert(data.message);
        btn.disabled = false;
        btn.querySelector('.modern-pay-text').innerHTML = `Pay Now <i class="bi bi-chevron-right ms-1"></i>`;
        return;
    }

    const options = {
        key: data.key,
        amount: data.amount,
        currency: "INR",
        name: "Blinkit",
        description: "Order Payment",
        order_id: data.order_id,
        handler: async function(response) {
            const verifyResponse = await fetch('/razorpay/verify', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    razorpay_payment_id: response.razorpay_payment_id,
                    razorpay_order_id:   response.razorpay_order_id,
                    razorpay_signature:  response.razorpay_signature
                })
            });
            const verifyData = await verifyResponse.json();
            if (verifyData.success) {
                showSuccess();
            } else {
                alert('Verification failed: ' + verifyData.message);
                btn.disabled = false;
                btn.querySelector('.modern-pay-text').innerHTML = `Pay Now <i class="bi bi-chevron-right ms-1"></i>`;
            }
        },
        prefill: { name: data.name, email: data.email, contact: data.contact },
        theme: { color: "#0c831f" }
    };

    const rzp = new Razorpay(options);
    rzp.on('payment.failed', function() {
        btn.disabled = false;
        btn.querySelector('.modern-pay-text').innerHTML = `Pay Now <i class="bi bi-chevron-right ms-1"></i>`;
    });
    rzp.open();
});

    document.getElementById('applyCouponBtn').addEventListener('click',async function() {
        const code=document.getElementById('couponCode').value;
        const response=await fetch('{{ route("apply.coupon") }}',
            {
                method:"POST",
                headers:{
                    'Content-Type':'application/json',
                    'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content
                },
                body:JSON.stringify({
                    code:code
                })
            });
            const data= await response.json();
            const messageBox=document.getElementById('couponMessage');
            if(data.success)
            {
                messageBox.innerHTML=
                `
                <div class="alert alert-success mt-2">
                    ${data.message}
                </div>
                `;
                location.reload();
            }
            else
            {
                messageBox.innerHTML=
                `
                <div class="alert alert-danger mt-2">
                    ${data.message}
                </div>
                `;
            }      
    });
</script>
@endsection