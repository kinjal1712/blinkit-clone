<section class="product-slider-section mb-4">

    <div class="section-header">

        <h5>

            {{ $title }}

        </h5>

        <a href="#">

            See all

        </a>

    </div>

    <div class="product-scroll">

        @foreach($products as $product)

            <div class="product-scroll-item">

                @include('frontend.components.product-card')

            </div>

        @endforeach

    </div>

</section>