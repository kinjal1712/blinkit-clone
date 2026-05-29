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

                    $originalPrice = $variant->price ?? 0;

                    $subtotal = $price * $item->quantity;

                    $total += $subtotal;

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

                    <div class="modern-order-qty d-flex align-items-center gap-2 flex-wrap">

                        <span>

                            {{ $item->quantity }} × ₹{{ $price }}

                        </span>

                        @if(
                            $variant &&
                            $variant->is_offer_active
                        )

                            <span class="checkout-original-price">

                                ₹{{ $originalPrice }}

                            </span>

                            <span class="checkout-off-badge">

                                {{ $variant->discount_percentage }}% OFF

                            </span>

                        @endif

                    </div>

                        <div class="modern-order-total">

                            ₹{{ $subtotal }}

                        </div>

                    </div>

                </div>

                @endforeach

            </div>



            @php
                $discount=session('coupon.discount',0);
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

                @if(session('coupon'))

                <div class="modern-bill-row text-success">

                    <span>

                        Coupon Discount
                        ({{ session('coupon.code') }})

                    </span>

                    <span>

                        - ₹{{ session('coupon.discount') }}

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
const hasAddress = @json((bool) $address);
const checkoutBtn =
document.getElementById('checkoutBtn');

checkoutBtn.addEventListener(
'click',
async function(e)
{
    e.preventDefault();

    if(!hasAddress)
    {
        Swal.fire({

            icon:'warning',

            title:'Address Required',

            text:'Please add/select delivery address first.',

            confirmButtonColor:'#0c831f'

        });

        return;
    }

    const method =
    document.querySelector(
    'input[name="payment_method"]:checked'
    ).value;

    const btn = this;

    btn.disabled = true;

    const btnText =
    btn.querySelector('.modern-pay-text');

    btnText.innerHTML =
    `<span class="spinner-border spinner-border-sm me-2"></span> Processing...`;

    // =========================
    // CASH ON DELIVERY
    // =========================

    if(method === 'cod')
    {
        try{

            const response =
            await fetch(
            '{{ route("place.order") }}',
            {
                method:'POST',

                headers:
                {
                    'X-CSRF-TOKEN':
                    document.querySelector(
                    'meta[name="csrf-token"]'
                    ).content,

                    'Accept':'application/json'
                }
            });

            const data =
            await response.json();

            if(data.success)
            {
                Swal.fire({

                    icon:'success',

                    title:'Order Placed 🎉',

                    text:'Your order has been placed successfully.',

                    confirmButtonColor:'#0c831f',

                    confirmButtonText:'View Orders'

                }).then(()=>{

                    window.location.href =
                    '/my-orders';

                });
            }
            else{

                Swal.fire({

                    icon:'error',

                    title:'Order Failed',

                    text:data.message ??
                    'Something went wrong'

                });

                resetCheckoutButton();
            }

        }catch(error){

            Swal.fire({

                icon:'error',

                title:'Server Error',

                text:'Please try again'

            });

            resetCheckoutButton();
        }

        return;
    }

    // =========================
    // RAZORPAY
    // =========================

    try{

        const response =
        await fetch('/razorpay/order',
        {
            method:'POST',

            headers:
            {
                'X-CSRF-TOKEN':
                document.querySelector(
                'meta[name="csrf-token"]'
                ).content,

                'Accept':'application/json'
            }
        });

        const data =
        await response.json();

        if(!data.success)
        {
            Swal.fire({

                icon:'warning',

                title:'Checkout Error',

                text:data.message

            });

            resetCheckoutButton();

            return;
        }

        const options = {

            key:data.key,

            amount:data.amount,

            currency:"INR",

            name:"Blinkit",

            description:"Order Payment",

            order_id:data.order_id,

            prefill:
            {
                name:data.name,
                email:data.email,
                contact:data.contact
            },

            theme:
            {
                color:"#0c831f"
            },

            handler: async function(response)
            {
                const verifyResponse =
                await fetch('/razorpay/verify',
                {
                    method:'POST',

                    headers:
                    {
                        'Content-Type':
                        'application/json',

                        'X-CSRF-TOKEN':
                        document.querySelector(
                        'meta[name="csrf-token"]'
                        ).content
                    },

                    body:JSON.stringify({

                        razorpay_payment_id:
                        response.razorpay_payment_id,

                        razorpay_order_id:
                        response.razorpay_order_id,

                        razorpay_signature:
                        response.razorpay_signature

                    })
                });

                const verifyData =
                await verifyResponse.json();

                if(verifyData.success)
                {
                    Swal.fire({

                        icon:'success',

                        title:'Payment Successful 🎉',

                        text:'Your order has been placed successfully.',

                        confirmButtonColor:'#0c831f',

                        confirmButtonText:'View Orders'

                    }).then(()=>{

                        window.location.href =
                        '/my-orders';

                    });
                }
                else{

                    Swal.fire({

                        icon:'error',

                        title:'Verification Failed',

                        text:verifyData.message

                    });

                    resetCheckoutButton();
                }
            }
        };

        const rzp =
        new Razorpay(options);

        rzp.on('payment.failed',
        function(){

            Swal.fire({

                icon:'error',

                title:'Payment Failed',

                text:'Your payment could not be completed.'

            });

            resetCheckoutButton();
        });

        rzp.open();

    }catch(error){

        Swal.fire({

            icon:'error',

            title:'Server Error',

            text:'Please try again'

        });

        resetCheckoutButton();
    }

    function resetCheckoutButton()
    {
        btn.disabled = false;

        btnText.innerHTML =
        `Pay Now <i class="bi bi-chevron-right ms-1"></i>`;
    }
});


</script>
@endsection