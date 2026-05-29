@extends('layouts.frontend')

@section('content')

<div class="blinkit-category-page">

    {{-- LEFT SIDEBAR --}}
    <aside class="blinkit-left-sidebar">

        <h3 class="blinkit-category-title">
            {{ $category->name }}
        </h3>

        <div class="blinkit-subcategory-list">

            @foreach($category->subcategories as $sub)

            <a href="{{ route('subcategory.products',
            [$category->slug,$sub->slug]) }}"

            class="blinkit-subcategory-item
            {{ request()->is('categories/'.$category->slug.'/'.$sub->slug) ? 'active' : '' }}">

                <img src="{{ asset('subcategories/'.$sub->image) }}"
                     alt="{{ $sub->name }}">

                <span>{{ $sub->name }}</span>

            </a>

            @endforeach

        </div>

    </aside>

    {{-- RIGHT CONTENT --}}
    <div class="blinkit-category-content">

        {{-- FILTER BAR --}}
        <div class="blinkit-top-filter-bar">

            <form method="GET"
                  class="d-flex align-items-center gap-3 flex-wrap">

                <select name="sort"
                        class="blinkit-filter-select">

                    <option value="">
                        Sort By
                    </option>

                    <option value="low_to_high"
                    {{ request('sort')=='low_to_high' ? 'selected' : '' }}>

                        Price Low to High

                    </option>

                    <option value="high_to_low"
                    {{ request('sort')=='high_to_low' ? 'selected' : '' }}>

                        Price High to Low

                    </option>

                </select>

                <label class="blinkit-stock-filter">

                    <input type="checkbox"
                           name="stock"
                           value="1"
                           {{ request('stock') ? 'checked' : '' }}>

                    In Stock

                </label>

                <button type="submit"
                        class="blinkit-apply-btn">

                    Apply

                </button>

            </form>

        </div>

        {{-- PRODUCTS GRID --}}
        <div class="blinkit-products-grid-new">

            @foreach($products as $product)

                @include('frontend.components.product-card',
                ['product'=>$product])

            @endforeach

        </div>

    </div>

</div>

@endsection