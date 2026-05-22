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
        'resources/js/app.js'
    ])

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{

            background:#f5f7fb;

            font-family:
            Inter,
            sans-serif;
        }

        .sidebar{

            width:260px;

            height:100vh;

            position:fixed;

            left:0;

            top:0;

            background:white;

            border-right:
            1px solid #ececec;

            padding:25px;
        }

        .brand{

            font-size:32px;

            font-weight:800;

            color:#0aad0a;

            margin-bottom:40px;
        }

        .sidebar-link{

            display:flex;

            align-items:center;

            padding:14px 18px;

            border-radius:16px;

            color:#555;

            text-decoration:none;

            margin-bottom:10px;

            font-weight:600;

            transition:0.3s;
        }

        .sidebar-link:hover{

            background:#0aad0a;

            color:white;
        }

        .sidebar-link i{

            margin-right:12px;

            font-size:18px;
        }

        .main-content{

            margin-left:260px;

            padding:30px;
        }

        .topbar{

            background:white;

            border-radius:22px;

            padding:18px 25px;

            margin-bottom:30px;

            display:flex;

            justify-content:space-between;

            align-items:center;

            box-shadow:
            0 4px 20px
            rgba(0,0,0,0.04);
        }

        .content-card{

            background:white;

            border-radius:24px;

            padding:25px;

            box-shadow:
            0 4px 20px
            rgba(0,0,0,0.04);
        }

        .btn-success{

            background:#0aad0a !important;

            border:none !important;

            border-radius:14px;

            padding:10px 20px;

            font-weight:600;
        }

        .table{

            vertical-align:middle;
        }

        .table th{

            border:none;

            color:#777;

            font-size:14px;
        }

        .table td{

            border:none;
        }

        .product-image{

            width:70px;

            height:70px;

            border-radius:18px;

            object-fit:cover;
        }

    </style>

</head>

<body>

<div class="sidebar">

    <div class="brand">

        <a class="BlinkitLogo__LogoContainer-sc-xocpjl-0 jzxMvs">

    </div>

    <a href="/dashboard"
       class="sidebar-link">

        <i class="bi bi-grid"></i>

        Dashboard

    </a>

    <a href="/category"
       class="sidebar-link">

        <i class="bi bi-tags"></i>

        Categories

    </a>

    <a href="/product"
       class="sidebar-link">

        <i class="bi bi-bag"></i>

        Products

    </a>

    <a href="{{route('admin.orders')}}" 
        class="sidebar-link">
        <i class="bi bi-cart"></i>
        Orders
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