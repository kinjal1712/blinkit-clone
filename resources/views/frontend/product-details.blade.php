@extends('layouts.frontend')

@section('content')

<div class="product-details-page">

    <div class="row g-5">

        {{-- LEFT — Image Gallery --}}
        <div class="col-lg-6">

            <div class="details-image-panel" id="zoomContainer">
                
                <div class="details-zoom-badge">
                    <i class="bi bi-zoom-in"></i> Hover to zoom
                </div>

                <div class="details-image-wrap" id="imageWrap">
                    <img src="{{ asset('products/'.$product->image) }}"
                         class="details-main-image"
                         id="mainImage"
                         alt="{{ $product->name }}">
                    <div class="zoom-lens" id="zoomLens"></div>
                </div>

                <div class="zoom-result" id="zoomResult"></div>

            </div>

            {{-- Thumbnail Slider --}}
            <div class="details-thumb-section mt-3">

                <button class="thumb-arrow thumb-prev" id="thumbPrev">
                    <i class="bi bi-chevron-left"></i>
                </button>

                <div class="details-thumb-track" id="thumbTrack">

                    <div class="details-thumb active" data-src="{{ asset('products/'.$product->image) }}">
                        <img src="{{ asset('products/'.$product->image) }}" alt="{{ $product->name }}">
                    </div>

                    @if($product->video)
                    <div class="details-thumb video-thumb"
                        data-video="{{ asset('products/videos/'.$product->video) }}">
                        <video muted>
                            <source src="{{ asset('products/videos/'.$product->video) }}">
                        </video>
                    </div>
                    @endif

                    @foreach($product->images as $img)
                    <div class="details-thumb" data-src="{{ asset('products/gallery/'.$img->image) }}">
                        <img src="{{ asset('products/gallery/'.$img->image) }}" alt="">
                    </div>
                    @endforeach

                </div>

                <button class="thumb-arrow thumb-next" id="thumbNext">
                    <i class="bi bi-chevron-right"></i>
                </button>

            </div>
            @php

            $details = explode("\n", $product->description);

            @endphp
        
            {{-- Product Details --}}
            <div class="blinkit-details-section">
                <h5 class="blinkit-details-title">
                    Product Details
                </h5>
                @php

                    $lines = preg_split(
                        '/\r\n|\r|\n/',
                        trim($product->description)
                    );

                    $lines = array_values(
                        array_filter($lines)
                    );

                @endphp
                {{-- FIRST DETAIL --}}
                <div class="blinkit-details-list">
                    <div class="blinkit-detail-row">
                        <div class="detail-label">
                            {{ $lines[0] ?? '' }}
                        </div>
                        <div class="detail-value">
                            {{ $lines[1] ?? '' }}
                        </div>
                    </div>
                </div>

                {{-- HIDDEN DETAILS --}}

                <div id="moreDetails"
                    style="display:none;">
                    <div class="blinkit-details-list">
                        @for($i = 2; $i < count($lines); $i += 2)
                            <div class="blinkit-detail-row">
                                <div class="detail-label">
                                    {{ $lines[$i] ?? '' }}
                                </div>
                                <div class="detail-value">
                                    {{ $lines[$i + 1] ?? '' }}
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>
                <button type="button"
                        class="view-more-details-btn"
                        id="toggleDetailsBtn">
                    View more details
                    <i class="bi bi-chevron-down"></i>
                </button>
            </div>
        </div>
        {{-- RIGHT — Info --}}
        <div class="col-lg-6">
            <div class="product-details-sticky">

                <nav class="details-breadcrumb mb-3">
                    <a href="/">Home</a>
                    <span>/</span>
                    <a href="#">{{ $product->category->name }}</a>
                    <span>/</span>
                    <span>{{ $product->name }}</span>
                </nav>

                <h1 class="details-product-title">{{ $product->name }}</h1>

                <div class="details-divider"></div>

                @php $firstVariant = $product->variants->first(); @endphp

                <div class="details-price-box">

                    <div class="d-flex align-items-center gap-2 flex-wrap">

                        {{-- DISCOUNTED PRICE --}}
                        <div class="details-main-price">

                            ₹<span id="productDiscountPrice">

                                {{ $firstVariant->discounted_price ?? $firstVariant->price }}

                            </span>

                        </div>

                        {{-- ORIGINAL PRICE --}}
                        <div class="details-original-price"
                            id="productOriginalPrice">

                            @if($firstVariant->is_offer_active)

                                ₹{{ $firstVariant->price }}

                            @endif

                        </div>

                        {{-- OFFER BADGE --}}
                        <div class="details-offer-badge"
                            id="productOfferBadge">

                            @if($firstVariant->is_offer_active)

                                {{ intval($firstVariant->discount_percentage) }}% OFF

                            @endif

                        </div>

                    </div>

                    <div class="details-tax-note">

                        Inclusive of all taxes

                    </div>

                </div>

                {{-- VARIANT SECTION --}}
                <div class="details-variant-section mb-4">

                    <h6 class="details-variant-title">Select Variant</h6>

                    <div class="details-variant-list">
                        @foreach($product->variants as $variant)
                            @php
                                $variantCartItem = null;
                                if(auth()->check() && auth()->user()->cart) {
                                    $variantCartItem = auth()->user()->cart->items
                                        ->where('product_variant_id', $variant->id)->first();
                                }
                            @endphp
                            <label class="variant-option">
                                <input type="radio"
                                    name="product_variant_id"
                                    value="{{ $variant->id }}"
                                    data-price="{{ $variant->price }}"
                                    data-original-price="{{ $variant->price }}"
                                    data-discount-price="{{ $variant->discounted_price }}"
                                    data-discount="{{ $variant->discount_percentage }}"
                                    data-offer-active="{{ $variant->is_offer_active }}"
                                    data-stock="{{ $variant->stock }}"
                                    data-cart-item-id="{{ $variantCartItem?->id ?? '' }}"
                                    data-qty="{{ $variantCartItem?->quantity ?? 0 }}"
                                    {{ $loop->first ? 'checked' : '' }}>
                                <div class="variant-box">
                                    @if($variantCartItem)
                                        <div class="variant-badge">{{ $variantCartItem->quantity }}</div>
                                    @endif
                                    <div class="variant-label">{{ $variant->label }}</div>
                                    <div class="variant-price-wrap">

                                        @if($variant->is_offer_active)

                                            <div class="variant-discount-price">

                                                ₹{{ $variant->discounted_price }}

                                            </div>

                                            <div class="variant-original-price">

                                                ₹{{ $variant->price }}

                                            </div>

                                        @else

                                            <div class="variant-discount-price">

                                                ₹{{ $variant->price }}

                                            </div>

                                        @endif

                                    </div>                                
                                </div>
                            </label>
                        @endforeach
                    </div>

                    {{-- ✅ SINGLE cart area div — correct, no nesting --}}
                    <div class="details-cart-area mt-3"
                         id="detailsCartArea"
                         data-product="{{ $product->id }}">
                    </div>

                </div>

                @php $defaultVariant = $product->variants->first(); @endphp

                <div class="mb-3">
                    @if($defaultVariant && $defaultVariant->stock > 0)
                        <span class="details-in-stock" id="stockStatus">
                            <i class="bi bi-check-circle-fill me-1"></i> In Stock
                        </span>
                    @else
                        <span class="details-out-stock" id="stockStatus">
                            <i class="bi bi-x-circle-fill me-1"></i> Out of Stock
                        </span>
                    @endif
                </div>

                <div class="details-divider"></div>

                <div class="details-why-section">
                    <h6 class="details-why-title">Why shop from us?</h6>
                    <div class="details-why-item">
                        <div class="details-why-icon"><i class="bi bi-lightning-charge-fill"></i></div>
                        <div>
                            <div class="details-why-name">10-Minute Delivery</div>
                            <div class="details-why-sub">Get items delivered to your doorstep from our stores near you, whenever you need them.</div>
                        </div>
                    </div>
                    <div class="details-why-item">
                        <div class="details-why-icon"><i class="bi bi-tag-fill"></i></div>
                        <div>
                            <div class="details-why-name">Best Prices & Offers</div>
                            <div class="details-why-sub">Best price destination with offers directly from the manufacturers.</div>
                        </div>
                    </div>
                    <div class="details-why-item">
                        <div class="details-why-icon"><i class="bi bi-grid-fill"></i></div>
                        <div>
                            <div class="details-why-name">Wide Assortment</div>
                            <div class="details-why-sub">Choose from 30,000+ products across food, personal care, household & other categories.</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="mt-5">
        @include('frontend.components.product-slider', [
            'title'    => 'Related Products',
            'products' => $relatedProducts
        ])
    </div>

    <div class="mt-5">
        @include('frontend.components.product-slider', [
            'title'    => 'People Also Bought',
            'products' => $relatedProducts1
        ])
    </div>

</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── THUMBNAIL SWITCHER — uses createElement, no template literals ──
    const thumbs = document.querySelectorAll('.details-thumb');
    thumbs.forEach(function(thumb) {
        thumb.addEventListener('click', function () {
            thumbs.forEach(function(t) { t.classList.remove('active'); });
            this.classList.add('active');

            var imageWrap = document.getElementById('imageWrap');
            var videoSrc  = this.dataset.video;
            var newSrc    = this.dataset.src;

            imageWrap.innerHTML = '';

            if (videoSrc) {
                // ✅ createElement — no template literals, no blade conflict
                var video   = document.createElement('video');
                video.className = 'details-main-image';
                video.controls  = true;
                video.autoplay  = true;
                video.muted     = true;
                var source  = document.createElement('source');
                source.src  = videoSrc;
                source.type = 'video/mp4';
                video.appendChild(source);
                imageWrap.appendChild(video);

            } else {
                var img       = document.createElement('img');
                img.src       = newSrc;
                img.className = 'details-main-image';
                img.id        = 'mainImage';
                img.alt       = '';
                var lens      = document.createElement('div');
                lens.className = 'zoom-lens';
                lens.id        = 'zoomLens';
                imageWrap.appendChild(img);
                imageWrap.appendChild(lens);
                setupZoom();
            }
        });
    });

    document.getElementById('thumbPrev').addEventListener('click', function() {
        document.getElementById('thumbTrack').scrollBy({ left: -120, behavior: 'smooth' });
    });
    document.getElementById('thumbNext').addEventListener('click', function() {
        document.getElementById('thumbTrack').scrollBy({ left: 120, behavior: 'smooth' });
    });

    // ── ZOOM ──
function setupZoom() {
    var wrap   = document.getElementById('imageWrap');
    var img    = document.getElementById('mainImage');
    var lens   = document.getElementById('zoomLens');
    var result = document.getElementById('zoomResult');
    var badge  = document.querySelector('.details-zoom-badge');

    if (!img || !lens || !result) return;

    result.style.backgroundImage = 'url(' + img.src + ')';

    function getCursorPos(e) {
        var r = img.getBoundingClientRect();
        return {
            x: (e.clientX || (e.touches && e.touches[0].clientX)) - r.left,
            y: (e.clientY || (e.touches && e.touches[0].clientY)) - r.top
        };
    }

    function moveLens(e) {
        e.preventDefault();
        var pos = getCursorPos(e);
        var x = Math.max(0, Math.min(
            pos.x - lens.offsetWidth  / 2,
            img.offsetWidth  - lens.offsetWidth
        ));
        var y = Math.max(0, Math.min(
            pos.y - lens.offsetHeight / 2,
            img.offsetHeight - lens.offsetHeight
        ));

        lens.style.left = x + 'px';
        lens.style.top  = y + 'px';

        /* Scale so the lens area fills the entire result panel */
        var scaleX = result.offsetWidth  / lens.offsetWidth;
        var scaleY = result.offsetHeight / lens.offsetHeight;

        result.style.backgroundSize =
            (img.offsetWidth  * scaleX) + 'px ' +
            (img.offsetHeight * scaleY) + 'px';

        result.style.backgroundPosition =
            '-' + (x * scaleX) + 'px ' +
            '-' + (y * scaleY) + 'px';
    }

    wrap.addEventListener('mouseenter', function() {
        lens.style.display   = 'block';
        result.style.display = 'block';
        if (badge) badge.style.opacity = '0';
    });
    wrap.addEventListener('mouseleave', function() {
        lens.style.display   = 'none';
        result.style.display = 'none';
        if (badge) badge.style.opacity = '1';
    });
    wrap.addEventListener('mousemove', moveLens);
}
setupZoom();

    // ── VARIANT SYNC ──
    var priceText   = document.getElementById('productDiscountPrice');
    var originalPrice   = document.getElementById('productOriginalPrice');  
    var offerBadge   = document.getElementById('productOfferBadge');  
    var stockStatus = document.getElementById('stockStatus');

    function syncCartArea() {
        var checked = document.querySelector('input[name="product_variant_id"]:checked');
        if (!checked) return;

        const offerActive =
        checked.dataset.offerActive == "1";

        if(offerActive)
        {
            priceText.innerText =
            checked.dataset.discountPrice;

            originalPrice.innerText =
            '₹' + checked.dataset.originalPrice;

            offerBadge.innerText =
            checked.dataset.discount + '% OFF';

            originalPrice.style.display =
            'block';

            offerBadge.style.display =
            'inline-block';
        }
        else
        {
            priceText.innerText =
            checked.dataset.originalPrice;

            originalPrice.style.display =
            'none';

            offerBadge.style.display =
            'none';
        }
        var stock = parseInt(checked.dataset.stock);
        if (stock > 0) {
            stockStatus.className = 'details-in-stock';
            stockStatus.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> In Stock';
        } else {
            stockStatus.className = 'details-out-stock-simple';
            stockStatus.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i> Out of Stock';
        }

        var qty = parseInt(checked.dataset.qty || 0);
        var cartItemId = checked.dataset.cartItemId;

        if (stock<=0) {
            document.getElementById('detailsCartArea').innerHTML='';
        } else if(qty>0 && cartItemId) {
            renderStepper(cartItemId,qty,checked.value,stock);
        } else {
            renderAddBtn(checked.value);
        }

    }

    syncCartArea();
    document.querySelectorAll('input[name="product_variant_id"]')
        .forEach(function(r) { r.addEventListener('change', syncCartArea); });
});

    // ── DESCRIPTION READ MORE ──
const toggleDetailsBtn =
document.getElementById(
'toggleDetailsBtn'
);

if(toggleDetailsBtn)
{
    toggleDetailsBtn.addEventListener(
    'click',
    function(){

        const moreDetails =
        document.getElementById(
            'moreDetails'
        );

        if(
            moreDetails.style.display
            === 'none'
        ){

            moreDetails.style.display =
            'block';

            this.innerHTML =
            `
            View less details
            <i class="bi bi-chevron-up"></i>
            `;
        }
        else{

            moreDetails.style.display =
            'none';

            this.innerHTML =
            `
            View more details
            <i class="bi bi-chevron-down"></i>
            `;
        }

    });
}

</script>
@endsection