<x-guest-layout>
@if($errors->any())

<script>

    document.addEventListener('DOMContentLoaded',()=>{

        Swal.fire({

            icon:'error',

            title:'Login Failed',

            text:'Invalid email or password',

            confirmButtonColor:'#0c831f'

        });

    });

</script>

@endif
<form method="POST" action="{{ route('login') }}">

    @csrf

    <div class="mb-3">

        <label class="form-label">Email</label>

        <input type="email"
               name="email"
               class="form-control"
               required>

    </div>

    <div class="mb-3">

        <label class="form-label">Password</label>

        <input type="password"
               name="password"
               class="form-control"
               required>

    </div>

    <div class="d-grid mb-3">

        <button class="btn btn-success">
            Login
        </button>

    </div>

    <div class="text-center mb-3">
        <button type="button" onclick="googleLogin()" class="btn btn-warning w-100">
            Login with Google
        </button>
    </div>

    <div class="text-center">

        <a href="/register">
            Create Account
        </a>

    </div>

</form>

</x-guest-layout>