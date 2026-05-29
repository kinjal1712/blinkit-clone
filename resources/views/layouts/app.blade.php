<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width,
          initial-scale=1.0">

    <title>Blinkit Admin</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js',
        'resources/css/admin.css'
    ])
        <meta name="csrf-token" content="{{ csrf_token() }}">


    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>

<div class="sidebar">

    <div class="brand">

        <a class="BlinkitLogo__LogoContainer-sc-xocpjl-0 jzxMvs">

    </div>

    <a href="/dashboard"
       class="sidebar-link {{ request()->is('dashboard') ? 'active' : '' }}">

        <i class="bi bi-grid"></i>

        Dashboard

    </a>

    <a href="/category"
       class="sidebar-link {{ request()->is('category*') ? 'active' : '' }}">

        <i class="bi bi-tags"></i>

        Categories

    </a>

    <a href="/product"
       class="sidebar-link {{ request()->is('product*') ? 'active' : '' }}">

        <i class="bi bi-bag"></i>

        Products

    </a>

    <a href="{{route('admin.orders')}}" 
        class="sidebar-link {{ request()->is('admin/orders*') ? 'active' : '' }}">
        <i class="bi bi-cart"></i>
        Orders
    </a>

    <a href="{{ route('coupon.index') }}" 
    class="sidebar-link {{ request()->is('coupon*') ? 'active' : '' }}">
        <i class="bi bi-ticket-perforated me-2"></i>

        Coupons
    </a>

    <a href="/"
       class="sidebar-link">

        <i class="bi bi-shop"></i>

        Store Front

    </a>

</div>

<div class="main-content">

    <div class="topbar">

        <div>

            <h4 class="fw-bold mb-0">

                Admin Dashboard

            </h4>

            <small class="text-muted">

                Manage your grocery platform

            </small>

        </div>

        <div class="d-flex align-items-center">

        <div class="me-3 text-end">

            <h6 class="mb-0 fw-bold">

                {{ auth()->user()->name ?? 'Admin' }}

            </h6>

            <small class="text-muted">

                    Admin

            </small>

</div>
</div>

    </div>

    @yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))

<script>

Swal.fire({

    toast:true,

    position:'top-end',

    icon:'success',

    title:'{{ session('success') }}',

    showConfirmButton:false,

    timer:3000

});

</script>

@endif

<script>

function confirmDelete(formId)
{
    Swal.fire({

        title:'Delete Item?',

        text:'This action cannot be undone.',

        icon:'warning',

        showCancelButton:true,

        confirmButtonColor:'#0aad0a',

        cancelButtonColor:'#ef4444',

        confirmButtonText:'Delete'

    })

    .then((result)=>{

        if(result.isConfirmed)
        {
            document
            .getElementById(formId)
            .submit();
        }

    });
}

</script>

</body>
</html>