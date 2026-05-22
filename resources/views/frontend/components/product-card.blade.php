<div class="product-card">

    <div class="product-image-wrapper">

        <a href="{{ route('product.details',$product->slug) }}"
           class="text-decoration-none text-dark">

            <img src="{{ asset('products/'.$product->image) }}"
                 class="product-image"
                 alt="{{ $product->name }}">

        </a>

    </div>

    <div class="product-content">

        <div class="delivery-time-tag">
            <i class="bi bi-lightning-charge-fill"></i>
            10 MINS
        </div>

        <h6 class="product-name">
            {{ $product->name }}
        </h6>

        <div class="product-qty">
            1 kg
        </div>

        <div class="product-footer">

            <div class="product-price">
                ₹{{ $product->variants->min('price') }}
            </div>

            <div class="cart-action">

                @auth

                <form class="add-to-cart-form">

                    @csrf

                    <input type="hidden"
                           name="product_id"
                           value="{{ $product->id }}">

                    <input type="hidden"
                           name="product_variant_id"
                           value="{{ $product->variants->first()?->id }}">


                    <button type="submit" class="blinkit-add-btn add-btn-main"
                        data-product="{{ $product->id }}"
                        data-variant="{{ $product->variants->first()?->id }}"
                            style="
                                width:76px;
                                height:36px;
                                border-radius:8px;
                                font-size:13px;
                            ">

                        ADD +

                    </button>

                </form>

                @else

                <a href="{{ route('login') }}"
                   class="add-btn-main d-flex align-items-center justify-content-center text-decoration-none">

                    ADD +

                </a>

                @endauth

            </div>

        </div>

    </div>

</div>