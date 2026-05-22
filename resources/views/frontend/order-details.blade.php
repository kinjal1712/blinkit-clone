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

                    <div class="detail-item-left">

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

                    </div>

                    <div class="detail-item-right">

                        <div class="detail-item-qty">

                            {{ $item->quantity }} × ₹{{ $item->price }}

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

                <div class="bill-row">
                    <span>Items Total</span>
                    <span>₹{{ $order->total_amount }}</span>
                </div>

                <div class="bill-row">
                    <span>Delivery Charge</span>
                    <span class="text-success">FREE</span>
                </div>

                <div class="bill-row">
                    <span>Handling Charge</span>
                    <span>₹5</span>
                </div>

                <div class="bill-total-row">
                    <span>Grand Total</span>
                    
                    <span>₹{{ $order->total_amount }}</span>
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

@endsection