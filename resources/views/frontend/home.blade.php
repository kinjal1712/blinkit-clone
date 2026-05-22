@extends('layouts.frontend')

@section('hero')
    @include('frontend.components.hero')
@endsection

@section('content')

<div class="home-wrapper">

    @include('frontend.components.category-slider')

    <section>
        @foreach($categories as $category)
            @if($category->products->count())
                @include('frontend.components.product-slider', [
                    'title' => $category->name,
                    'products' => $category->products
                    ])  
            @endif
        @endforeach

    </section>

</div>

@endsection