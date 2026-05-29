@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">

                Orders Management

            </h3>

            <p class="text-muted mb-0">

                Manage and monitor all customer orders

            </p>

        </div>

    </div>

    {{-- STATS CARDS --}}
    <div class="row g-4 mb-4">

        <div class="col-md-3">

            <div class="content-card dashboard-card">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-muted mb-2">

                            Total Orders

                        </div>

                        <h3 class="fw-bold mb-0">

                            {{ $orders->total() }}

                        </h3>

                    </div>

                    <div class="dashboard-icon bg-primary-subtle text-primary">

                        <i class="bi bi-bag-check-fill"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="content-card dashboard-card">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-muted mb-2">

                            Pending

                        </div>

                        <h3 class="fw-bold mb-0 text-warning">

                            {{ $orders->where('status','pending')->count() }}

                        </h3>

                    </div>

                    <div class="dashboard-icon bg-warning-subtle text-warning">

                        <i class="bi bi-clock-history"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="content-card dashboard-card">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-muted mb-2">

                            Delivered

                        </div>

                        <h3 class="fw-bold mb-0 text-success">

                            {{ $orders->where('status','delivered')->count() }}

                        </h3>

                    </div>

                    <div class="dashboard-icon bg-success-subtle text-success">

                        <i class="bi bi-check-circle-fill"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="content-card dashboard-card">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-muted mb-2">

                            Revenue

                        </div>

                        <h3 class="fw-bold mb-0 text-success">

                            ₹{{ number_format($orders->sum('total_amount'),2) }}

                        </h3>

                    </div>

                    <div class="dashboard-icon bg-success-subtle text-success">

                        <i class="bi bi-currency-rupee"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- FILTER BAR --}}
    <div class="content-card mb-4">

        <form method="GET">

            <div class="row g-3 align-items-center">

                <div class="col-md-4">

                    <div class="position-relative">

                        <i class="bi bi-search product-search-icon"></i>

                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               class="form-control product-search-input"
                               placeholder="Search order id or customer...">

                    </div>

                </div>

                <div class="col-md-3">

                    <select name="status"
                            class="form-select product-filter-select">

                        <option value="">

                            All Status

                        </option>

                        <option value="pending"
                            {{ request('status') == 'pending' ? 'selected' : '' }}>

                            Pending

                        </option>

                        <option value="confirmed"
                            {{ request('status') == 'confirmed' ? 'selected' : '' }}>

                            Confirmed

                        </option>

                        <option value="out_for_delivery"
                            {{ request('status') == 'out_for_delivery' ? 'selected' : '' }}>

                            Out For Delivery

                        </option>

                        <option value="delivered"
                            {{ request('status') == 'delivered' ? 'selected' : '' }}>

                            Delivered

                        </option>

                        <option value="cancelled"
                            {{ request('status') == 'cancelled' ? 'selected' : '' }}>

                            Cancelled

                        </option>

                    </select>

                </div>

                <div class="col-md-2">

                    <button class="btn btn-success w-100">

                        Filter

                    </button>

                </div>

            </div>

        </form>

    </div>

    {{-- TABLE --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table align-middle admin-table mb-0">

                    <thead class="admin-table-head">

                        <tr>

                            <th>Order ID</th>

                            <th>Customer</th>

                            <th>Products</th>

                            <th>Total</th>

                            <th>Payment</th>

                            <th>Status</th>

                            <th>Date</th>

                            <th class="text-center">

                                Action

                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($orders as $order)

                        <tr>

                            <td>

                                <div class="fw-bold">

                                    #{{ $order->id }}

                                </div>

                            </td>

                            <td>

                                <div class="fw-semibold">

                                    {{ $order->user->name }}

                                </div>

                                <small class="text-muted">

                                    {{ $order->user->email }}

                                </small>

                            </td>

                            <td style="min-width:220px;">

                                @foreach($order->items->take(2) as $item)

                                    <div class="mb-1">

                                        {{ $item->product->name }}

                                        <span class="text-muted">

                                            × {{ $item->quantity }}

                                        </span>

                                    </div>

                                @endforeach

                                @if($order->items->count() > 2)

                                    <small class="text-success">

                                        +{{ $order->items->count()-2 }} more items

                                    </small>
                                @endif

                            </td>

                            <td>

                                <div class="fw-bold text-success">

                                    ₹{{ number_format($order->total_amount,2) }}

                                </div>

                            </td>

                            <td>

                                <span class="badge bg-light text-dark border rounded-pill px-3 py-2">

                                    {{ ucfirst($order->payment_method) }}

                                </span>

                            </td>

                            <td>

                                @if($order->status == 'pending')

                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-2">

                                        Pending

                                    </span>

                                @elseif($order->status == 'confirmed')

                                    <span class="badge bg-info rounded-pill px-3 py-2">

                                        Confirmed

                                    </span>

                                @elseif($order->status == 'out_for_delivery')

                                    <span class="badge bg-primary rounded-pill px-3 py-2">

                                        Out For Delivery

                                    </span>

                                @elseif($order->status == 'delivered')

                                    <span class="badge bg-success rounded-pill px-3 py-2">

                                        Delivered

                                    </span>

                                @else

                                    <span class="badge bg-danger rounded-pill px-3 py-2">

                                        Cancelled

                                    </span>

                                @endif

                            </td>

                            <td>

                                {{ $order->created_at->format('d M Y') }}

                                <br>

                                <small class="text-muted">

                                    {{ $order->created_at->format('h:i A') }}

                                </small>

                            </td>

                            <td class="text-center">

                                <a href="{{ route('admin.orders.show',$order->id) }}"
                                   class="btn btn-dark btn-sm rounded-pill px-3">

                                    View

                                </a>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="8"
                                class="text-center py-5 text-muted">

                                No Orders Found

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

                <div class="mt-4">

                    {{ $orders->withQueryString()->links() }}

                </div>



            </div>

        </div>

    </div>

</div>

@endsection
