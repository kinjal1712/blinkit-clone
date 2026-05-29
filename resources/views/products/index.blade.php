@extends('layouts.app')

@section('content')

{{-- HEADER --}}
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold mb-1">
            Products
        </h3>

        <small class="text-muted">
            Manage all grocery products
        </small>

    </div>

        <div class="d-flex justify-content-between mb-3">

            <form action="{{route('products.import') }}"
            method="POST" enctype="multipart/form-data"
            class="d-inline">
            @csrf
            <input type="file" name="file" class="form-control d-inline" style="width:250px" required>
            <button class="btn btn-primary">
                <i class="bi bi-upload"></i>
                Import Excel
            </button>
            </form>
            <div>
                <a href="{{ route('products.export') }}"
                class="btn btn-success">

                    <i class="bi bi-file-earmark-excel"></i>
                    Export Excel

                </a>

                <a href="{{ route('product.create') }}"
                class="btn btn-primary">

                    <i class="bi bi-plus-circle"></i>
                    Add Product

                </a>
            </div>

        </div>
</div>

{{-- FILTER BAR --}}
<form method="GET">
<div class="content-card mb-4">

    <div class="row g-3 align-items-center">

        <div class="col-md-4">

            <div class="position-relative">

                <i class="bi bi-search product-search-icon"></i>

                <input type="text"
                        name="search"
                        value="{{request('search') }}"
                       class="form-control product-search-input"
                       placeholder="Search products...">

            </div>

        </div>

        <div class="col-md-3">

            <select name="category" class="form-select product-filter-select">

                <option>
                    All Categories
                </option>

                @foreach($categories as $category)

                <option value="{{ $category->id }}"
                    {{ request('category') == $category->id ? 'selected' : ' '  }}>
                    {{ $category->name }}
                </option>

                @endforeach

            </select>

        </div>

        <div class="col-md-3">

            <select name="stock" class="form-select product-filter-select">

                <option>
                    Stock Status
                </option>

                <option value="in_stock" {{ request('stock') == 'in_stock' ? 'selected' : '' }}> In Stock </option>

                <option value="out_stock" {{ request('stock') == 'out_stock' ? 'selected' : '' }}> Out Stock </option>

            </select>

        </div>

        <div class="col-md-2 text-end">

            <button class="btn btn-light border px-4">

                Filter

            </button>
            <a href="{{ route('product.index') }}"
            class="btn btn-light border"> Reset </a>

        </div>

    </div>

</div>
</form>
{{-- TABLE --}}
<div class="content-card p-0 overflow-hidden">

    <div class="table-responsive">

        <table class="table align-middle modern-product-table mb-0">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Variants</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>

                </tr>

            </thead>

            <tbody>

                @forelse($products as $product)

                @php
                    $firstVariant = $product->variants->first();
                    $hasOffer = $firstVariant?->is_offer_active;
                @endphp

                <tr>

                    {{-- ID --}}
                    <td class="fw-semibold text-muted">

                        #{{ $product->id }}

                    </td>

                    {{-- PRODUCT --}}
                    <td>

                        <div class="d-flex align-items-center">

                            <div class="product-admin-img-wrap">

                                @if($product->image)

                                <img src="{{ asset('products/'.$product->image) }}"
                                     class="product-admin-img">

                                @endif

                            </div>

                            <div class="ms-3">

                                <div class="fw-bold">

                                    {{ $product->name }}

                                </div>

                                <div class="small text-muted">

                                    SKU :
                                    {{ $product->sku }}

                                </div>

                                <div class="small text-muted">

                                    {{ $product->brand }}

                                </div>

                            </div>

                        </div>

                    </td>

                    {{-- CATEGORY --}}
                    <td>

                        <div class="fw-semibold">

                            {{ $product->category->name }}

                        </div>

                        <small class="text-muted">

                            {{ $product->subcategory?->name }}

                        </small>

                    </td>

                    {{-- VARIANTS --}}
                    <td>

                        @foreach($product->variants as $variant)

                        <span class="variant-badge">

                            {{ $variant->label }}

                        </span>

                        @endforeach

                    </td>

                    {{-- PRICE --}}
                    <td>

                        @if($hasOffer)

                            <div class="fw-bold text-success">

                                ₹{{ $firstVariant->discounted_price }}

                            </div>

                            <small class="text-decoration-line-through text-muted">

                                ₹{{ $firstVariant->price }}

                            </small>

                            <div>

                                <span class="offer-badge-admin">

                                    {{ intval($firstVariant->discount_percentage) }}% OFF

                                </span>

                            </div>

                        @else

                            <div class="fw-bold">

                                ₹{{ $product->variants->min('price') ?? 0 }}

                            </div>

                        @endif

                    </td>

                    {{-- STOCK --}}
                    <td>

                        @if($product->variants->sum('stock') > 0)

                            <span class="stock-badge in-stock">

                                In Stock

                            </span>

                        @else

                            <span class="stock-badge out-stock">

                                Out of Stock

                            </span>

                        @endif

                    </td>

                    {{-- STATUS --}}
                    <td>

                        @if($product->status == 1)

                            <span class="status-badge active-status">

                                Active

                            </span>

                        @else

                            <span class="status-badge draft-status">

                                Draft

                            </span>

                        @endif

                    </td>

                    {{-- ACTION --}}
                    <td>

                        <div class="d-flex justify-content-center gap-2">

                            <a href="{{ route('product.edit',$product->id) }}"
                               class="btn btn-light border btn-sm action-btn">

                                <i class="bi bi-pencil-square"></i>

                            </a>

                            <form id="delete-form-{{ $product->id }}"
                                  action="{{ route('product.destroy',$product->id) }}"
                                  method="POST">

                                @csrf
                                @method('DELETE')

                                <button type="button"
                                        onclick="confirmDelete(
                                        'delete-form-{{ $product->id }}'
                                        )"
                                        class="btn btn-light border btn-sm action-btn text-danger">

                                    <i class="bi bi-trash"></i>

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="8" class="text-center py-5">

                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486740.png"
                             width="110"
                             class="mb-3">

                        <h5 class="fw-bold">
                            No Products Found
                        </h5>

                        <p class="text-muted">
                            Start adding products to your store
                        </p>

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>
    <div class="mt-4">

        {{ $products->withQueryString()->links() }}

    </div>
@endsection
