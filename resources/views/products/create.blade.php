@extends('layouts.app')

@section('content')

<div class="card shadow border-0">

    <div class="card-body p-4">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h3 class="mb-1 fw-bold">
                    Add Product
                </h3>

            </div>

        </div>

        <form action="{{ route('product.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            {{-- CATEGORY + BRAND --}}
            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="fw-semibold mb-2">
                        Category
                    </label>

                    <select name="category_id" id="categorySelect"
                            class="form-control @error('category_id') is-invalid @enderror">

                        <option value="">
                            Select Category
                        </option>

                        @foreach($categories as $category)

                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>

                                {{ $category->name }}

                            </option>

                        @endforeach

                    </select>

                    @error('category_id')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                    @enderror

                </div>
                <div class="col-md-6 mb-3">

                    <label class="fw-semibold mb-2">
                        Subcategory
                    </label>

                    <select name="subcategory_id" id="subcategorySelect" class="form-control">

                        <option value="">
                            Select Subcategory
                        </option>

                    </select>   
                    @error('subcategory_id')

                    <div class="text-danger">

                        {{ $message }}

                    </div>

                    @enderror

                </div>

                <div class="col-md-6 mb-3">

                    <label class="fw-semibold mb-2">
                        Brand
                    </label>

                    <input type="text"
                           name="brand"
                           class="form-control"
                           placeholder="Amul, Coca Cola..."
                           value="{{ old('brand') }}">
                           @error('brand')

                            <div class="text-danger">

                                {{ $message }}

                            </div>

                            @enderror

                </div>

            </div>

            {{-- PRODUCT NAME --}}
            <div class="mb-3">

                <label class="fw-semibold mb-2">
                    Product Name
                </label>

                <input type="text"
                       name="name"
                       class="form-control"
                       placeholder="Enter product name"
                       value="{{ old('name') }}">

                @error('name')

                    <div class="text-danger">
                        {{ $message }}
                    </div>

                @enderror

            </div>

            {{-- DESCRIPTION --}}
            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="fw-semibold mb-2">
                        Full Description
                    </label>

                    <textarea name="description"
                              rows="5"
                              class="form-control"
                              placeholder="Detailed product description...">{{ old('description') }}</textarea>
                            @error('description')

                            <div class="text-danger">

                                {{ $message }}

                            </div>

                            @enderror
                </div>

            </div>

            {{-- MAIN IMAGE --}}
            <div class="mb-3">

                <label class="fw-semibold mb-2">
                    Product Image
                </label>

                <input type="file"
                       name="image"
                       class="form-control">
                       <div id="mainImgPreview" class="mt-2"></div>
                @error('image')

                    <div class="text-danger">
                        {{ $message }}
                    </div>

                @enderror

            </div>

            {{-- GALLERY --}}
            <div class="mb-3">

                <label class="fw-semibold mb-2">
                    Gallery Images
                </label>

                <input type="file"
                       name="gallery[]"
                       class="form-control"
                       multiple>
                       <div id="galleryPreview" class="d-flex flex-wrap gap-2 mt-2"></div>
                @error('gallery.*')

                    <div class="text-danger">
                        {{ $message }}
                    </div>

                @enderror

            </div>

            {{-- VIDEO --}}
            <div class="mb-4">

                <label class="fw-semibold mb-2">
                    Product Video
                </label>

                <input type="file"
                       name="video"
                       class="form-control"
                       accept="video/mp4,video/webm">

                <small class="text-muted">
                    Upload short product demo video
                </small>
                @error('video')

                <div class="text-danger">

                    {{ $message }}

                </div>

                @enderror

            </div>

            {{-- VARIANTS --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <h5 class="mb-0 fw-bold">
                            Product Variants
                        </h5>

                        <button type="button"
                                class="btn btn-success btn-sm"
                                id="addVariantBtn">

                            + Add Variant

                        </button>

                    </div>

                    <div id="variantWrapper">

                        <div class="row g-3 variant-row mb-3">

                            <div class="col-md-3">

                                <input type="text"
                                       name="variant_label[]"
                                       class="form-control"
                                       placeholder="500ml, 1kg, Large">
                                        @error('variant_label.*')

                                        <div class="text-danger">

                                            {{ $message }}

                                        </div>

                                        @enderror
                            </div>

                            <div class="col-md-2">

                                <input type="number"
                                       name="variant_price[]"
                                       class="form-control"
                                       placeholder="Price">

                                       @error('variant_price.*')

                                        <div class="text-danger">

                                            {{ $message }}

                                        </div>

                                        @enderror

                            </div>

                            <div class="col-md-2">

                                <input type="number"
                                    name="variant_discount[]"
                                    class="form-control"
                                    placeholder="Discount %">

                            </div>
                            <div class="col-md-1 d-flex align-items-center">

                                <div class="form-check">

                                    <input type="checkbox"
                                        name="variant_offer_active[0]"
                                        value="1"
                                        class="form-check-input">

                                </div>

                            </div>

                            <div class="col-md-2">

                                <input type="number"
                                       name="variant_stock[]"
                                       class="form-control"
                                       placeholder="Stock">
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

                    </div>

                </div>

            </div>

            {{-- TAGS --}}
            <div class="mb-3">

                <label class="fw-semibold mb-2">
                    Product Tags
                </label>

                <input type="text"
                       name="tags"
                       class="form-control"
                       placeholder="milk,dairy,fresh">

            </div>

            {{-- STATUS --}}
            <div class="mb-4">

                <label class="fw-semibold mb-2">
                    Product Status
                </label>

                <select name="status" class="form-control">

                    <option value="1">
                        Active
                    </option>

                    <option value="0">
                        Draft
                    </option>

                </select>

            </div>

            {{-- SUBMIT --}}
            <button class="btn btn-success px-5">

                Save Product

            </button>

        </form>

    </div>

</div>

{{-- VARIANT JS --}}
<script>

document.getElementById('addVariantBtn').addEventListener('click', function () {

    let html = `

    <div class="row g-3 variant-row mb-3">

        <div class="col-md-3">

            <input type="text"
                   name="variant_label[]"
                   class="form-control"
                   placeholder="500ml, 1kg">

        </div>

        <div class="col-md-2">

            <input type="number"
                   name="variant_price[]"
                   class="form-control"
                   placeholder="Price">

        </div>

        <div class="col-md-2">

            <input type="number"
                name="variant_discount[]"
                class="form-control"
                placeholder="Discount %">

        </div>

        <div class="col-md-1 d-flex align-items-center">

            <div class="form-check">

                <input type="checkbox"
                    name="variant_offer_active[\${document.querySelectorAll('.variant-row').length}]"
                    value="1"
                    class="form-check-input">

            </div>

        </div>

        <div class="col-md-2">

            <input type="number"
                   name="variant_stock[]"
                   class="form-control"
                   placeholder="Stock">

        </div>

        <div class="col-md-2">

            <button type="button"
                    class="btn btn-danger w-100 removeVariantBtn">

                Remove

            </button>

        </div>

    </div>

    `;

    document.getElementById('variantWrapper')
            .insertAdjacentHTML('beforeend', html);

});

document.addEventListener('click', function(e){

    if(e.target.classList.contains('removeVariantBtn'))
    {
        e.target.closest('.variant-row').remove();
    }

});

document.getElementById('categorySelect')
.addEventListener('change', function(){

    let categoryId = this.value;

    fetch('/get-subcategories/' + categoryId)

    .then(response => response.json())

    .then(data => {

        let subcategory =
        document.getElementById('subcategorySelect');

        subcategory.innerHTML =
        `<option value="">Select Subcategory</option>`;

        data.forEach(item => {

            subcategory.innerHTML += `

                <option value="${item.id}">

                    ${item.name}

                </option>

            `;
        });

    });

});

</script>

@endsection