@extends('layouts.orders')

@section('orders-content')

<div class="container py-4">

    <a href="{{ route('my.orders') }}"
       class="back-orders-btn">

        <i class="bi bi-arrow-left"></i>
        Back to Orders

    </a>

    <div class="order-details-wrapper">

        {{-- LEFT --}}
        <div class="order-details-main">

            {{-- HEADER --}}
            <div class="details-card">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <div class="detail-order-id">

                            Order {{ $order->id }}

                        </div>

                        <div class="detail-order-date">

                            {{ $order->created_at->format('d M Y • h:i A') }}

                        </div>

                    </div>
                    
                        <span class="order-status-badge status-{{$order->status}}"
                            data-order-status="{{$order->id}}">
                                {{ str_replace('_',' ',$order->status) }}
                        </span>

                </div>

            </div>

            {{-- ITEMS --}}
            <div class="details-card">

                <div class="details-section-title">
                    Order Items
                </div>

                @foreach($order->items as $item)

                <div class="detail-item-row">
                    <a href="{{ route('product.details', $item->product->slug) }}" 
                    class="detail-item-left text-decaoration-none text-dark">

                        <img src="{{ asset('products/'.$item->product->image) }}"
                             class="detail-item-image">

                        <div>

                            <div class="detail-item-name">

                                {{ $item->product->name }}

                            </div>

                            <div class="detail-item-variant">

                                {{ $item->variant?->label }}

                            </div>

                        </div>

                    </a>

                    <div class="detail-item-right">

                        <div class="detail-item-qty">

                            {{ $item->quantity }} * ₹{{ $item->price }}

                        </div>

                    </div>

                </div>

                @endforeach

            </div>

            {{-- BILL DETAILS --}}
            <div class="details-card">

                <div class="details-section-title">

                    Bill Details

                </div>

                @php

                    $deliveryCharge =
                    $order->delivery_charge ?? 0;

                    $handlingCharge =
                    $order->handling_charge ?? 0;

                    $couponDiscount =
                    $order->coupon_discount ?? 0;

                    $grandTotal =
                    $order->total_amount;

                    $itemsTotal =
                    $grandTotal
                    -
                    $deliveryCharge
                    -
                    $handlingCharge
                    +
                    $couponDiscount;

                @endphp

                {{-- ITEMS TOTAL --}}
                <div class="bill-row">

                    <span class="bill-label">

                        <i class="bi bi-bag"></i>

                        Items Total

                    </span>

                    <span class="bill-value">

                        ₹{{ number_format($itemsTotal,2) }}

                    </span>

                </div>

                {{-- DELIVERY --}}
                <div class="bill-row">

                    <span class="bill-label">

                        <i class="bi bi-bicycle"></i>

                        Delivery Charge

                    </span>

                    <span class="bill-value">

                        ₹{{ number_format($deliveryCharge,2) }}

                    </span>

                </div>

                {{-- HANDLING --}}
                <div class="bill-row">

                    <span class="bill-label">

                        <i class="bi bi-box-seam"></i>

                        Handling Charge

                    </span>

                    <span class="bill-value">

                        ₹{{ number_format($handlingCharge,2) }}

                    </span>

                </div>

                {{-- COUPON --}}
                @if($couponDiscount > 0)

                <div class="bill-row discount-row">

                    <span class="bill-label text-success">

                        <i class="bi bi-ticket-perforated"></i>

                        Coupon Discount

                        @if($order->coupon_code)

                        <small>

                            ({{ $order->coupon_code }})

                        </small>

                        @endif

                    </span>

                    <span class="bill-value text-success">

                        - ₹{{ number_format($couponDiscount,2) }}

                    </span>

                </div>

                @endif

                <div class="bill-divider"></div>

                {{-- GRAND TOTAL --}}
                <div class="bill-total-row">

                    <span>

                        Grand Total

                    </span>

                    <span>

                        ₹{{ number_format($grandTotal,2) }}

                    </span>

                </div>

            </div>

            {{-- ORDER DETAILS --}}
            <div class="details-card">

                <div class="details-section-title">
                    Order Details
                </div>

                <div class="detail-info-block">

                    <div class="detail-label">
                        Payment Method
                    </div>

                    <div class="detail-value">
                        {{ strtoupper($order->payment_method) }}
                    </div>

                </div>

                <div class="detail-info-block">

                    <div class="detail-label">
                        Order Placed
                    </div>

                    <div class="detail-value">
                        {{ $order->created_at->format('d M Y • h:i A') }}
                    </div>

                </div>

                @if($order->address)

                <div class="detail-info-block">

                    <div class="detail-label">
                        Delivery Address
                    </div>

                    <div class="detail-value">

                        {{ $order->address->name }}

                        <br>

                        {{ $order->address->phone }}

                        <br>

                        {{ $order->address->address }},
                        {{ $order->address->city }},
                        {{ $order->address->state }} -
                        {{ $order->address->pincode }}

                    </div>

                </div>

                @endif

            </div>

            <div class="delivery-eta-box">
                <div class="eta-title">
                    Estimated Arrival
                </div>
            
                <div class="eta-time" id="etaText">
                    Calculating...
                </div>
            </div>
            <div class="delivery-tracking-card">

                <h5 class="fw-bold mb-3">

                    Live Delivery Tracking

                </h5>

                <div id="deliveryMap"></div>

            </div>

            {{-- HELP --}}
            <div class="details-card">

                <div class="details-section-title">
                    Need Help?
                </div>

                <a href="#"
                   class="details-action-btn">

                    Chat Support

                </a>

                @if($order->status == 'pending')

                <a href="#"
                   class="details-action-btn cancel-btn">

                    Cancel Order

                </a>

                @endif

            </div>

        </div>

    </div>
</div>
<script>

document.addEventListener('DOMContentLoaded',()=>{

    window.deliveryMap=L.map('deliveryMap').setView(
        [21.1702,72.8311],13
    );
    L.tileLayer(
        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            attribution:'© OpenStreetMap'
        }
    ).addTo(window.deliveryMap);

    window.riderMarker = L.marker(
        [21.1702,72.8311]
    ).addTo(window.deliveryMap);

    window.riderMarker.bindPopup(
        '🛵 Delivery Partner'
    ).openPopup();

});

document.addEventListener('DOMContentLoaded',()=>{
    const routeCoordinates=[
        [21.1702,72.8311],
        [21.1710,72.8320],
        [21.1720,72.8330],
        [21.1730,72.8340],
        [21.1740,72.8350],
        [21.1750,72.8360],
        [21.1760,72.8370]
    ];
    let currentIndex=0;

    const etaText=document.getElementById('etaText');

    fetch('/update-order-status/{{$order->id}}',{
        method:'POST',
        headers:{
            'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content
        },
        body:new URLSearchParams({
            status:'out_for_delivery'
        })
    });
    
    const trackingInterval=setInterval(() => {

        const remainingPoints=routeCoordinates.length-currentIndex;
        if(remainingPoints<=2)
        {
            fetch('/update-order-status/{{$order->id}}',{
                method:'POST',
                headers:{
                    'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content
                },
                body:new URLSearchParams({
                    status:'arriving'
                })
            });
        }
        const etaSeconds=remainingPoints * 3;
        etaText.innerText=etaSeconds + ' sec';

       if(currentIndex >= routeCoordinates.length)
        {
            clearInterval(trackingInterval);
            window.riderMarker.bindPopup('Order Delivered...').openPopup();
            etaText.innerText='Delivered...';

            fetch('/update-order-status/{{$order->id}}',{
                method:'POST',
                headers:{
                    'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content
                },
                body:new URLSearchParams({
                    status:'delivered'
                })
            });
            return;

        } 

        const coordinate=routeCoordinates[currentIndex];
        fetch('/delivery/update-location/{{$order->id}}',{
            method:'POST',
            headers:{
                'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content
            },
            body:new URLSearchParams({
                latitude:coordinate[0],
                longitude:coordinate[1]
            })
        });
        currentIndex++;
    }, 3000);
});
    
</script>

@endsection