@extends('layouts.orders')

@section('orders-content')

<div class="blinkit-orders-content">

    <div class="orders-header-row">

        <h2 class="orders-page-title">
            My Orders
        </h2>

    </div>

    @if($orders->count())

    <div class="orders-grid">

        @foreach($orders as $order)

        <div class="modern-order-card">

            {{-- TOP --}}
            <div class="modern-order-top">

                <div>

                    <div class="modern-order-id">
                        Order #{{ $order->id }}
                    </div>

                    <div class="modern-order-date">
                        {{ $order->created_at->format('d M Y • h:i A') }}
                    </div>

                </div>

                <span class="modern-order-status status-{{$order->status}}"
                      data-order-status="{{$order->id}}">

                    {{ str_replace('_',' ',$order->status) }}

                </span>

            </div>

            {{-- PRODUCTS --}}
            <div class="modern-order-products">

                @foreach($order->items->take(4) as $item)

                <div class="modern-product-img-wrap">
                    <a href="{{ route('product.details', $item->product->slug) }}" 
                    class="detail-item-left text-decaoration-none text-dark">

                    <img
                        src="{{ asset('products/'.$item->product->image) }}"
                        class="modern-product-img"
                    >
                    </a>
                </div>

                @endforeach

                @if($order->items->count() > 4)

                <div class="modern-more-items">

                    +{{ $order->items->count() - 4 }}

                </div>

                @endif

            </div>

            {{-- SUMMARY --}}
            <div class="modern-order-summary">

                <div>

                    <div class="modern-order-items">

                        {{ $order->items->count() }} Items

                    </div>

                <div class="modern-order-payment">

                    {{ strtoupper($order->payment_method) }}

                </div>

                @if($order->coupon_code)

                    <div class="small text-success fw-semibold mt-1">

                        Coupon:
                        {{ $order->coupon_code }}

                    </div>

                @endif

                </div>

                <div class="modern-order-price">

                    ₹{{ $order->total_amount }}

                        @if($order->coupon_discount > 0)

                            <div class="text-success small fw-semibold">

                                Saved ₹{{ $order->coupon_discount }}

                            </div>

                        @endif

                </div>

            </div>

            {{-- BUTTON --}}
            <a href="{{ route('order.details',$order->id) }}"
               class="modern-order-btn">

                View Details

                <i class="bi bi-arrow-right-short"></i>

            </a>

        </div>

        @endforeach

    </div>

    <div class="order-pagination">
        {{ $orders->links() }}     
    </div>

    @else

    <div class="orders-empty-modern">

        <img
            src="https://cdn-icons-png.flaticon.com/512/4555/4555971.png"
            width="130"
        >

        <h4>No Orders Yet</h4>

        <p>Your orders will appear here once you place them.</p>

    </div>

    @endif

</div>

@endsection