@extends('layouts.frontend')

@section('content')

<div class="container py-4">

    <h4 class="fw-bold mb-4">

        Search Results for:
        "{{ $search }}"

    </h4>

    <div class="row g-3">

        @forelse($products as $product)

            <div class="col-lg-2 col-md-3 col-6">

                @include(
                'frontend.components.product-card',
                ['product'=>$product]
                )

            </div>

        @empty

            <div class="text-center py-5">

                <h5>
                    No Products Found
                </h5>

            </div>

        @endforelse

    </div>

</div>

@endsection