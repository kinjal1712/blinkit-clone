@extends('layouts.app')

@section('content')

<div class="container py-4">

    <h3 class="fw-bold mb-4">
        Orders Management
    </h3>

    <div class="d-flex gap-3 mb-4">

    <select class="form-select w-auto">
        <option>All Orders</option>
        <option>Pending</option>
        <option>Delivered</option>
    </select>

    <input type="text"
           class="form-control w-25"
           placeholder="Search Order ID">

    </div>

    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Customer</th>

                        <th>Products</th>

                        <th>Total</th>

                        <th>Payment</th>

                        <th>Status</th>

                        <th>Date</th>

                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($orders as $order)

                        <tr>

                            <td>
                                #{{ $order->id }}
                            </td>

                            <td>

                                <div>
                                    {{ $order->user->name }}
                                </div>

                                <small class="text-muted">

                                    {{ $order->user->email }}

                                </small>

                            </td>

                            <td>

                                @foreach($order->items as $item)

                                    <div class="mb-2">

                                        {{ $item->product->name }}

                                        <small class="text-muted">

                                            ({{ $item->quantity }})

                                        </small>

                                    </div>

                                @endforeach

                            </td>

                            <td>

                                ₹{{ $order->total_amount }}

                            </td>

                            <td>

                            {{ $order->payment_method }}

                            </td>

                            <td>

                                <form action="{{ route('admin.orders.status',$order->id) }}"
                                      method="POST">

                                    @csrf
                                    <select name="status"
                                            onchange="this.form.submit()"
                                            class="form-select">

                                        <option
                                            value="pending"

                                            {{ $order->status=='pending'?'selected':'' }}>

                                            Pending

                                        </option>

                                        <option
                                            value="confirmed"

                                            {{ $order->status=='confirmed'?'selected':'' }}>

                                            Confirmed

                                        </option>

                                        <option
                                            value="out_for_delivery"

                                            {{ $order->status=='out_for_delivery'?'selected':'' }}>

                                            Out For Delivery

                                        </option>

                                        <option
                                            value="delivered"

                                            {{ $order->status=='delivered'?'selected':'' }}>

                                            Delivered

                                        </option>

                                        <option
                                            value="cancelled"

                                            {{ $order->status=='cancelled'?'selected':'' }}>

                                            Cancelled

                                        </option>

                                    </select>

                                </form>

                            </td>

                            <td>

                                {{ $order->created_at->format('d M Y') }}

                            </td>

                            <td>

                                <a href="{{ route('admin.orders.show',$order->id) }}"
                                class="btn btn-sm btn-dark rounded-pill px-3">
                                    View
                                </a>
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection