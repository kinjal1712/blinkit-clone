@extends('layouts.frontend')

@section('content')

<div class="blinkit-orders-page">

    <div class="container">

        <div class="blinkit-orders-layout">

            {{-- LEFT SIDEBAR --}}
            <div class="blinkit-orders-sidebar">

                <div class="orders-user-box">

                    <div class="orders-user-phone">
                        {{ auth()->user()->phone ?? auth()->user()->email }}
                    </div>

                </div>

                <a href="#" class="orders-side-link active">
                    <i class="bi bi-bag"></i>
                    My Orders
                </a>

                <a href="#"
                   class="orders-side-link"
                   data-bs-toggle="modal"
                   data-bs-target="#addressModal">

                    <i class="bi bi-geo-alt"></i>
                    My Addresses

                </a>

                <a href="#" class="orders-side-link">

                    <i class="bi bi-person"></i>
                    Account

                </a>

                <form method="POST" action="{{ route('logout') }}">

                    @csrf

                    <button class="orders-side-link border-0 bg-white w-100 text-start">

                        <i class="bi bi-box-arrow-right"></i>
                        Logout

                    </button>

                </form>

            </div>
            <div class="blinkit-orders-content">
                @yield('orders-content')
            </div>
        </div>
    </div>
</div>
@endsection