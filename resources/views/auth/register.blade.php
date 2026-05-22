<x-guest-layout>

<form method="POST" action="{{ route('register') }}">

    @csrf

    <div class="mb-3">

        <label class="form-label">Name</label>

        <input type="text"
               name="name"
               class="form-control"
               required>

    </div>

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

    <div class="mb-3">

        <label class="form-label">
            Confirm Password
        </label>

        <input type="password"
               name="password_confirmation"
               class="form-control"
               required>

    </div>

    <div class="d-grid mb-3">

        <button class="btn btn-success">
            Register
        </button>

    </div>

    <div class="text-center">

        <a href="/login">
            Already have account?
        </a>

    </div>

</form>

</x-guest-layout>