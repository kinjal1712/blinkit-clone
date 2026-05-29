@extends('layouts.app')

@section('content')

<div class="card shadow border-0">

    <div class="card-body p-4">

        <h3 class="mb-4 fw-bold">
            Edit Product
        </h3>

        <form action="{{ route('product.update',$product->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            {{-- CATEGORY + SUBCATEGORY --}}
            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="fw-semibold mb-2">
                        Category
                    </label>

                    <select name="category_id"
                            id="categorySelect"
                            class="form-control">

                        @foreach($categories as $category)

                            <option value="{{ $category->id }}"
                                {{ $product->category_id == $category->id ? 'selected' : '' }}>

                                {{ $category->name }}

                            </option>

                        @endforeach
                        @error('category_id')

                        <div class="text-da">

                            {{ $message }}

                        </div>

                        @enderror
                    </select>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="fw-semibold mb-2">
                        Subcategory
                    </label>

                    <select name="subcategory_id"
                            id="subcategorySelect"
                            class="form-control">

                        <option value="">
                            Select Subcategory
                        </option>

                        @foreach($subcategories as $subcategory)

                            <option value="{{ $subcategory->id }}"
                                {{ $product->subcategory_id == $subcategory->id ? 'selected' : '' }}>

                                {{ $subcategory->name }}

                            </option>

                        @endforeach

                    </select>

                </div>

            </div>

            {{-- BRAND --}}
            <div class="mb-3">

                <label class="fw-semibold mb-2">
                    Brand
                </label>

                <input type="text"
                       name="brand"
                       value="{{ $product->brand }}"
                       class="form-control">

            </div>

            {{-- PRODUCT NAME --}}
            <div class="mb-3">

                <label class="fw-semibold mb-2">
                    Product Name
                </label>

                <input type="text"
                       name="name"
                       value="{{ $product->name }}"
                       class="form-control">
                    @error('name')

                    <div class="text-danger">
                        {{ $message }}
                    </div>
                    @enderror
            </div>

            {{-- DESCRIPTION --}}
            <div class="mb-3">

                <label class="fw-semibold mb-2">
                    Full Description
                </label>

                <textarea name="description"
                          class="form-control"
                          rows="6">{{ $product->description }}</textarea>
                            @error('description')

                            <div class="text-danger">

                                {{ $message }}

                            </div>

                            @enderror
            </div>

            {{-- MAIN IMAGE --}}
            <div class="mb-3">

                <label class="fw-semibold mb-2">
                    New Main Image
                </label>

                <input type="file"
                       name="image"
                       class="form-control">
                @error('image')

                    <div class="text-danger">
                        {{ $message }}
                    </div>

                @enderror
            </div>

            @if($product->image)

            <img src="{{ asset('products/'.$product->image) }}"
                 width="120"
                 class="rounded shadow-sm mb-3">

            @endif
                @error('gallery.*')

                    <div class="text-danger">
                        {{ $message }}
                    </div>

                @enderror

            {{-- VIDEO --}}
            <div class="mb-3">

                <label class="fw-semibold mb-2">
                    Product Video
                </label>

                <input type="file"
                       name="video"
                       class="form-control">
                @error('video')

                <div class="text-danger">

                    {{ $message }}

                </div>

                @enderror


            </div>

            @if($product->video)

            <video width="220"
                   controls
                   class="rounded shadow-sm mb-3">

                <source src="{{ asset('products/videos/'.$product->video) }}">

            </video>

            @endif

            {{-- GALLERY --}}
            <div class="mb-4">

                <label class="fw-semibold mb-2">
                    Gallery Images
                </label>

                <input type="file"
                       name="gallery[]"
                       class="form-control"
                       multiple>

            </div>

            {{-- OLD GALLERY --}}
            <div class="d-flex gap-3 flex-wrap mb-4">

                @foreach($product->images as $img)

                    <img src="{{ asset('products/gallery/'.$img->image) }}"
                         width="90"
                         class="rounded border p-1">

                @endforeach

            </div>

            {{-- VARIANTS --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <h5 class="fw-bold mb-0">
                            Product Variants
                        </h5>

                        <button type="button"
                                class="btn btn-success btn-sm"
                                id="addVariantBtn">

                            + Add Variant

                        </button>

                    </div>

                    <div id="variantWrapper">

                        @foreach($product->variants as $variant)

                        <div class="row g-3 variant-row mb-3">

                            <div class="col-md-4">

                                <input type="text"
                                       name="variant_label[]"
                                       value="{{ $variant->label }}"
                                       class="form-control">
                                        @error('variant_label.*')

                                        <div class="text-danger">

                                            {{ $message }}

                                        </div>

                                        @enderror
                            </div>

                            <div class="col-md-2">

                                <input type="number"
                                       name="variant_price[]"
                                       value="{{ $variant->price }}"
                                       class="form-control">
                                        @error('variant_price.*')

                                        <div class="text-danger">

                                            {{ $message }}

                                        </div>

                                        @enderror

                            </div>

                            <div class="col-md-2">

                                <input type="number"
                                    name="variant_discount[]"
                                    value="{{ $variant->discount_percentage }}"
                                    class="form-control"
                                    placeholder="Discount %">

                            </div>

                            <div class="col-md-1 d-flex align-items-center">

                                <div class="form-check">

                                    <input type="checkbox"
                                        name="variant_offer_active[{{ $loop->index }}]"
                                        value="1"
                                        class="form-check-input"

                                        {{ $variant->is_offer_active ? 'checked' : '' }}>

                                    <label class="form-check-label">

                                        Offer

                                    </label>

                                </div>

                            </div>

                            <div class="col-md-2">

                                <input type="number"
                                       name="variant_stock[]"
                                       value="{{ $variant->stock }}"
                                       class="form-control">
                                       @error('variant_stock.*')

                                        <div class="text-danger">

                                            {{ $message }}

                                        </div>

                                        @enderror

                            </div>

                            <div class="col-md-2">

                                <button type="button"
                                        class="btn btn-danger w-100 removeVariantBtn">

                                    Remove

                                </button>

                            </div>

                        </div>

                        @endforeach

                    </div>

                </div>

            </div>

            {{-- TAGS --}}
            <div class="mb-3">

                <label class="fw-semibold mb-2">
                    Tags
                </label>

                <input type="text"
                       name="tags"
                       value="{{ $product->tags }}"
                       class="form-control">

            </div>

            {{-- STATUS --}}
            <div class="mb-4">

                <label class="fw-semibold mb-2">
                    Status
                </label>

                <select name="status"
                        class="form-control">

                    <option value="1"
                        {{ $product->status == 1 ? 'selected' : '' }}>

                        Active

                    </option>

                    <option value="0"
                        {{ $product->status == 0 ? 'selected' : '' }}>

                        Draft

                    </option>

                </select>

            </div>

            <button class="btn btn-success px-5">

                Update Product

            </button>

        </form>

    </div>

</div>

@endsection