@extends('layouts.app')

@section('content')

<div class="dashboard-header mb-4">

    <div>

        <h2 class="dashboard-title">

            Dashboard

        </h2>

        <p class="dashboard-subtitle">

            Welcome back 👋
            Here's your store overview

        </p>

    </div>

</div>

{{-- ========================= --}}
{{-- STATS --}}
{{-- ========================= --}}

<div class="row g-4">

    <div class="col-md-3">

        <div class="dashboard-stat-card">

            <div class="dashboard-stat-icon bg-primary-subtle">

                <i class="bi bi-bag"></i>

            </div>

            <div>

                <div class="dashboard-stat-label">

                    Total Orders

                </div>

                <div class="dashboard-stat-value">

                    {{ $totalOrders }}

                </div>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="dashboard-stat-card">

            <div class="dashboard-stat-icon bg-success-subtle">

                <i class="bi bi-currency-rupee"></i>

            </div>

            <div>

                <div class="dashboard-stat-label">

                    Total Sales

                </div>

                <div class="dashboard-stat-value text-success">

                    ₹{{ number_format($totalSales,2) }}

                </div>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="dashboard-stat-card">

            <div class="dashboard-stat-icon bg-warning-subtle">

                <i class="bi bi-box-seam"></i>

            </div>

            <div>

                <div class="dashboard-stat-label">

                    Products

                </div>

                <div class="dashboard-stat-value">

                    {{ $totalProducts }}

                </div>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="dashboard-stat-card">

            <div class="dashboard-stat-icon bg-danger-subtle">

                <i class="bi bi-people"></i>

            </div>

            <div>

                <div class="dashboard-stat-label">

                    Users

                </div>

                <div class="dashboard-stat-value">

                    {{ $totalUsers }}

                </div>

            </div>

        </div>

    </div>

</div>

{{-- ========================= --}}
{{-- CHART + RECENT ORDERS --}}
{{-- ========================= --}}

<div class="row mt-4 g-4">

    {{-- CHART --}}
    <div class="col-lg-8">

        <div class="dashboard-card-box">

            <div class="dashboard-card-header">

                <h5>

                    Sales Overview

                </h5>

                <span class="badge bg-success-subtle text-success">

                    Last 7 Days

                </span>

            </div>

            <canvas id="salesChart"
                    height="110">

            </canvas>

        </div>

    </div>

    {{-- RECENT ORDERS --}}
    <div class="col-lg-4">

        <div class="dashboard-card-box">

            <div class="dashboard-card-header">

                <h5>

                    Recent Orders

                </h5>

            </div>

            @forelse($latestOrder as $order)

            <div class="recent-order-item">

                <div>

                    <div class="recent-order-id">

                        Order #{{ $order->id }}

                    </div>

                    <small class="text-muted">

                        {{ $order->created_at->diffForHumans() }}

                    </small>

                </div>

                <div class="recent-order-price">

                    ₹{{ number_format($order->total_amount,2) }}

                </div>

            </div>

            @empty

            <div class="text-muted">

                No orders yet

            </div>

            @endforelse

        </div>

    </div>

</div>

{{-- ========================= --}}
{{-- TOP PRODUCTS --}}
{{-- ========================= --}}

<div class="row mt-4">

    <div class="col-12">

        <div class="dashboard-card-box">

            <div class="dashboard-card-header">

                <h5>

                    Latest Products

                </h5>

            </div>

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Product</th>
                            <th>Brand</th>
                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($topProducts as $product)

                        <tr>

                            <td>

                                #{{ $product->id }}

                            </td>

                            <td>

                                {{ $product->name }}

                            </td>

                            <td>

                                {{ $product->brand }}

                            </td>

                            <td>

                                @if($product->status)

                                <span class="badge bg-success">

                                    Active

                                </span>

                                @else

                                <span class="badge bg-danger">

                                    Draft

                                </span>

                                @endif

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx =
document.getElementById('salesChart');

new Chart(ctx,{

    type:'line',

    data:{

        labels:@json($salesLabels),

        datasets:[{

            label:'Sales',

            data:@json($salesTotals),

            borderColor:'#16a34a',

            backgroundColor:'rgba(22,163,74,.12)',

            tension:.4,

            fill:true,

            borderWidth:3,

            pointRadius:4,

            pointBackgroundColor:'#16a34a'

        }]
    },

    options:{

        responsive:true,

        plugins:{
            legend:{
                display:false
            }
        },

        scales:{
            y:{
                beginAtZero:true
            }
        }
    }
});

</script>

@endsection
