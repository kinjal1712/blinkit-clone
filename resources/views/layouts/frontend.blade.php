<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Blinkit</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js',
        'resources/css/frontend.css',
    ])
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
          rel="stylesheet">
        
    <meta name="auth" content="{{ auth()->check() ? 'true' : 'false' }}">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

    @if(auth()->check())
    
    <meta name="user-id" content="{{ auth()->id() }}">

    @endif

</head>

<body>

<nav class="navbar navbar-expand-lg">

    <div class="container navbar-inner">

        {{-- LOGO --}}
        <a href="/" class="brand d-flex align-items-center gap-2 text-decoration-none">
        <div class="brand-text">
            <span class="blink-text">blink</span><span class="it-text">it</span>
        </div>
        </a>
        <br>

        {{-- LOCATION --}}
        @php
            $addresses=auth()->check()?auth()->user()?->addresses:collect();
            $selectedAddress=$addresses->where('is_default',1)->first();
        @endphp
        @auth

        <button class="location-btn"
                data-bs-toggle="modal"
                data-bs-target="#addressModal">

            <i class="bi bi-geo-alt-fill"></i>

            <div class="d-flex flex-column text-start">

                <small class="fw-bold">
                    Delivery in 10 minutes
                </small>

                @if($selectedAddress)
                <span class="fw-semibold text-dark" style="font-size:13px; line-height:1.2;">
                    {{ ucfirst($selectedAddress->type) }} 
                </span>
                <span class="location-text">
                    {{ Str::limit($selectedAddress->address,32) }}
                </span>
                @else
                <span class="location-text">
                    Add address
                </span>
                @endif
            </div>

        </button>

        @else

        <a href="{{ route('login') }}"
        class="location-btn text-decoration-none">

            <i class="bi bi-geo-alt-fill"></i>

            <div class="d-flex flex-column text-start">

                <small class="fw-bold">
                    Delivery in 10 minutes
                </small>

                <span class="location-text">
                    Add Address
                </span>

            </div>

        </a>

        @endauth

        {{-- SEARCH --}}
        <form action="{{ route('search.page') }}"
            method="GET"
            class="search-wrapper mx-4 flex-grow-1">

            <i class="bi bi-search search-icon"></i>

            <input type="text"
                id="liveSearchInput"
                name="search"
                class="search-input"
                placeholder='Search "milk" or "chips"'
                value="{{ request('search') }}">

        </form>

{{-- RIGHT NAVBAR --}}
<div class="d-flex align-items-center gap-3 navbar-right-section">

    @auth

        {{-- PROFILE --}}
        <div class="dropdown">

            <button
                class="btn border-0 bg-transparent d-flex align-items-center gap-2 p-0 navbar-profile-btn"
                type="button"
                data-bs-toggle="dropdown">

                <i class="bi bi-person-circle fs-5"></i>

                <span class="fw-semibold text-dark">
                    {{ auth()->user()->name }}
                </span>

            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow border-0">

                <li>

                    <a class="dropdown-item" href="#">

                        <i class="bi bi-person me-2"></i>

                        Profile

                    </a>

                </li>

                <li>

                    <a class="dropdown-item"
                       href="{{ route('my.orders') }}">

                        <i class="bi bi-bag me-2"></i>

                        My Orders

                    </a>

                </li>

                <li><hr class="dropdown-divider"></li>

                <li>

                    <form method="POST"
                          action="{{ route('logout') }}">

                        @csrf

                        <button type="submit"
                                class="dropdown-item text-danger">

                            <i class="bi bi-box-arrow-right me-2"></i>

                            Logout

                        </button>

                    </form>

                </li>

            </ul>

        </div>

        {{-- NOTIFICATIONS --}}
        <div class="dropdown">

            <button
                class="btn border-0 bg-transparent position-relative p-0"
                type="button"
                id="notificationDropdownBtn"
                data-bs-toggle="dropdown"
            >

                <i class="bi bi-bell fs-5"></i>

                @if(auth()->user()->unreadNotifications->count())

                    <span class="notification-badge"
                          id="notificationBadge">

                        {{ auth()->user()->unreadNotifications->count() }}

                    </span>

                @endif

            </button>

            <div class="dropdown-menu dropdown-menu-end notification-menu shadow border-0"
                 id="notificationList">

                <div class="notification-header">

                    Notifications

                </div>

                @forelse(auth()->user()->notifications->take(5) as $notification)

                    <a
                        href="{{ route('order.details',$notification->data['order_id']) }}"
                        class="notification-item dropdown-item"
                    >

                        <div class="notification-icon">

                            <i class="bi bi-bag-check"></i>

                        </div>

                        <div>

                            <div class="notification-text">

                                {{ $notification->data['message'] }}

                            </div>

                            <small class="notification-time">

                                {{ $notification->created_at->diffForHumans() }}

                            </small>

                        </div>

                    </a>

                @empty

                    <div class="notification-empty">

                        No notifications

                    </div>

                @endforelse

            </div>

        </div>

    @else

        {{-- LOGIN --}}
        <a href="{{ route('login') }}"
           class="btn btn-light fw-semibold px-4 py-2 rounded-3">

            Login

        </a>

    @endauth

    {{-- CART --}}
    <button class="cart-btn d-flex align-items-center gap-2"
            data-bs-toggle="offcanvas"
            data-bs-target="#cartDrawer">

        <svg width="18"
             height="18"
             viewBox="0 0 24 24"
             fill="none"
             xmlns="http://www.w3.org/2000/svg">

            <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"
                  stroke="white"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"/>

            <line x1="3"
                  y1="6"
                  x2="21"
                  y2="6"
                  stroke="white"
                  stroke-width="2"
                  stroke-linecap="round"/>

            <path d="M16 10a4 4 0 01-8 0"
                  stroke="white"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"/>

        </svg>

        <span>My Cart</span>

        <span class="cart-count-badge">

                @php
                $cartCount=0;
                if(auth()->check() && auth()->user()->cart) 
                {
                    $cartCount=auth()->user()->cart->items->sum('quantity');
                }
                @endphp
            <span id="cart-count">
                {{ $cartCount }}
            </span>

        </span>

    </button>

</div>
</nav>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>


{{-- HERO: full-width, outside container --}}
<div class="hero-outer">
    <div class="container">
        @yield('hero')
    </div>
</div>

<div class="container main-container">
    @yield('content')
</div>

@include('frontend.components.cart-sidebar')

<div class="modal fade"
     id="addressModal"
     tabindex="-1"
     aria-hidden="true"
     data-bs-backdrop="static"
     data-bs-keyboard="false">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content border-0 rounded-4">

            {{-- HEADER --}}
            <div class="modal-header border-0">

                <h5 class="modal-title fw-bold">
                    Manage Address
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>

            </div>

            {{-- BODY --}}
            <div class="modal-body p-0">

                <div class="row g-0">

                    {{-- LEFT --}}
                    <div class="col-md-5 border-end">

                        <div class="p-4">

                            <div class="d-flex justify-content-between align-items-center mb-3">

                                <h5 class="fw-bold mb-0">
                                    Saved Addresses
                                </h5>

                                <span class="text-muted small">
                                    {{ $addresses->count() }} saved
                                </span>

                            </div>

                            <div class="saved-addresses-wrap">

                                @foreach($addresses as $address)

                                <div class="saved-address-card
                                    {{ $address->is_default ? 'active' : '' }}">

                                    <div>

                                        <div class="saved-address-type">

                                            {{ ucfirst($address->type) }}

                                        </div>

                                        <div class="saved-address-text">

                                            {{ $address->address }}

                                        </div>

                                        <div class="saved-address-meta">

                                            {{ $address->city }},
                                            {{ $address->state }}

                                        </div>

                                    </div>

                                    @if(!$address->is_default)

                                    <form action="{{ route('address.default',$address->id) }}"
                                          method="POST">

                                        @csrf

                                        <button class="btn btn-sm btn-outline-success">

                                            Select

                                        </button>

                                    </form>

                                    @else

                                    <span class="badge bg-success">

                                        Active

                                    </span>

                                    @endif

                                </div>

                                @endforeach

                            </div>

                        </div>

                    </div>

                    {{-- RIGHT --}}
                    <div class="col-md-7">

                        <div class="p-4">

                            <h4 class="fw-bold mb-4">
                                Add New Address
                            </h4>

                            <button type="button"
                                    class="btn btn-light w-100 mb-3"
                                    id="detectLocationBtn">

                                <i class="bi bi-crosshair"></i>

                                Detect My Location

                            </button>

                            <form action="{{ route('address.store') }}"
                                  method="POST">

                                @csrf

                                <div class="mb-3">

                                    <select name="type"
                                            class="form-control">

                                        <option value="home">
                                            Home
                                        </option>

                                        <option value="work">
                                            Work
                                        </option>

                                    </select>

                                </div>

                                <div class="mb-3">

                                    <input type="text"
                                           name="name"
                                           class="form-control"
                                           placeholder="Full Name">

                                </div>

                                <div class="mb-3">

                                    <input type="text"
                                           name="phone"
                                           class="form-control"
                                           placeholder="Phone Number">

                                </div>

                                <div class="mb-3">

                                    <textarea name="address"
                                              class="form-control"
                                              placeholder="Full Address"></textarea>

                                </div>

                                <div class="row">

                                    <div class="col-md-6 mb-3">

                                        <input type="text"
                                               name="city"
                                               id="cityInput"
                                               class="form-control"
                                               placeholder="City">

                                    </div>

                                    <div class="col-md-6 mb-3">

                                        <input type="text"
                                               name="state"
                                               id="stateInput"
                                               class="form-control"
                                               placeholder="State">

                                    </div>

                                </div>

                                <div class="mb-3">

                                    <input type="text"
                                           name="pincode"
                                           id="pincodeInput"
                                           class="form-control"
                                           placeholder="Pincode">

                                </div>

                                <div class="form-check mb-3">

                                    <input type="checkbox"
                                           name="is_default"
                                           class="form-check-input">

                                    <label class="form-check-label">

                                        Set as default address

                                    </label>

                                </div>

                                <button class="btn btn-success w-100">

                                    Save Address

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

@vite('resources/js/frontend.js')

@yield('scripts')

</body>
</html>