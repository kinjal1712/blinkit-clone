@extends('layouts.app')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">
                Order #{{ $order->id }}
            </h3>

            <small class="text-muted">

                {{ $order->created_at->format('d M Y • h:i A') }}

            </small>

        </div>

        <span class="order-status-badge status-{{ $order->status }}">

            {{ str_replace('_',' ',$order->status) }}

        </span>

    </div>

    <div class="row g-4">

        {{-- LEFT --}}
        <div class="col-lg-8">

            {{-- ORDER ITEMS --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-body p-4">

                    <h5 class="fw-bold mb-4">

                        Order Items

                    </h5>

                    @foreach($order->items as $item)

                        <div class="d-flex justify-content-between align-items-center border-bottom py-3">

                            <div class="d-flex align-items-center gap-3">

                                <img src="{{ asset('products/'.$item->product->image) }}"
                                     width="70"
                                     height="70"
                                     class="rounded-3 object-fit-cover">

                                <div>

                                    <div class="fw-semibold">

                                        {{ $item->product->name }}

                                    </div>

                                    <small class="text-muted">

                                        {{ $item->variant?->label }}

                                    </small>

                                </div>

                            </div>

                            <div class="text-end">

                                <div class="fw-semibold">

                                    {{ $item->quantity }} × ₹{{ $item->price }}

                                </div>

                                <small class="text-success">

                                    ₹{{ $item->quantity * $item->price }}

                                </small>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

            {{-- BILL DETAILS --}}
            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body p-4">

                    <h5 class="fw-bold mb-4">

                        Bill Details

                    </h5>

                    <div class="d-flex justify-content-between mb-3">

                        <span>Items Total</span>

                        <span>

                            ₹{{ $order->total_amount }}

                        </span>

                    </div>

                    <div class="d-flex justify-content-between mb-3">

                        <span>Delivery Charge</span>

                        <span class="text-success">

                            FREE

                        </span>

                    </div>

                    <hr>

                    <div class="d-flex justify-content-between fw-bold fs-5">

                        <span>Total</span>

                        <span>

                            ₹{{ $order->total_amount }}

                        </span>

                    </div>

                </div>

            </div>

        </div>

        {{-- RIGHT --}}
        <div class="col-lg-4">

            {{-- CUSTOMER --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-body p-4">

                    <h5 class="fw-bold mb-4">

                        Customer Details

                    </h5>

                    <div class="mb-3">

                        <small class="text-muted d-block">

                            Name

                        </small>

                        <div class="fw-semibold">

                            {{ $order->user->name }}

                        </div>

                    </div>

                    <div class="mb-3">

                        <small class="text-muted d-block">

                            Email

                        </small>

                        <div>

                            {{ $order->user->email }}

                        </div>

                    </div>

                    <div>

                        <small class="text-muted d-block">

                            Phone

                        </small>

                        <div>

                            {{ $order->user->phone ?? 'N/A' }}

                        </div>

                    </div>

                </div>

            </div>

            {{-- PAYMENT --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-body p-4">

                    <h5 class="fw-bold mb-4">

                        Payment Details

                    </h5>

                    <div class="mb-3">

                        <small class="text-muted d-block">

                            Payment Method

                        </small>

                        <div class="fw-semibold text-uppercase">

                            {{ $order->payment_method }}

                        </div>

                    </div>

                    <div class="mb-3">

                        <small class="text-muted d-block">

                            Payment Status

                        </small>

                        <div class="fw-semibold text-success">

                            {{ $order->payment_status }}

                        </div>

                    </div>

                    @if($order->payment_id)

                        <div>

                            <small class="text-muted d-block">

                                Payment ID

                            </small>

                            <div style="font-size:13px">

                                {{ $order->payment_id }}

                            </div>

                        </div>

                    @endif

                </div>

            </div>

            {{-- STATUS --}}
            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body p-4">

                    <h5 class="fw-bold mb-4">

                        Update Status

                    </h5>

                    <form action="{{ route('admin.orders.status',$order->id) }}"
                          method="POST">

                        @csrf

                        <select name="status"
                                onchange="this.form.submit()"
                                class="form-select">

                            <option value="pending"
                                {{ $order->status=='pending'?'selected':'' }}>

                                Pending

                            </option>

                            <option value="confirmed"
                                {{ $order->status=='confirmed'?'selected':'' }}>

                                Confirmed

                            </option>

                            <option value="out_for_delivery"
                                {{ $order->status=='out_for_delivery'?'selected':'' }}>

                                Out For Delivery

                            </option>

                            <option value="delivered"
                                {{ $order->status=='delivered'?'selected':'' }}>

                                Delivered

                            </option>

                            <option value="cancelled"
                                {{ $order->status=='cancelled'?'selected':'' }}>

                                Cancelled

                            </option>

                        </select>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<style>

.order-status-badge{
    padding:8px 16px;
    border-radius:999px;
    font-size:13px;
    font-weight:600;
    text-transform:capitalize;
}

.status-pending{
    background:#fff3cd;
    color:#856404;
}

.status-confirmed{
    background:#dbeafe;
    color:#1d4ed8;
}

.status-out_for_delivery{
    background:#ede9fe;
    color:#6d28d9;
}

.status-delivered{
    background:#dcfce7;
    color:#15803d;
}

.status-cancelled{
    background:#fee2e2;
    color:#dc2626;
}

</style>

@endsection