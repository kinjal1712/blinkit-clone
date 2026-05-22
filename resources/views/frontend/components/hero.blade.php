<section class="hero-carousel mb-4">

    <div id="heroCarousel"
         class="carousel slide"
         data-bs-ride="carousel" 
         data-bs-interval="1500">

        <div class="carousel-inner">

            {{-- slide 1 --}}
            <div class="carousel-item active" >

                <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?q=80&w=1400"
                     class="hero-banner-image">

                <div class="hero-overlay"></div>

                <div class="hero-content">

                    <span class="hero-tag">

                        UP TO 40% OFF
                    </span>

                    <h1>

                        Fresh Groceries
                        Delivered Fast

                    </h1>

                    <p>

                        Fruits, vegetables and daily essentials
                        at your doorstep in minutes.

                    </p>

                    <button>

                        Shop Now

                    </button>

                </div>

            </div>

            {{-- slide 2 --}}
            <div class="carousel-item">

                <img src="https://images.unsplash.com/photo-1506617420156-8e4536971650?q=80&w=1400"
                     class="hero-banner-image">

                <div class="hero-overlay"></div>

                <div class="hero-content">

                    <span class="hero-tag">

                        FREE DELIVERY
                    </span>

                    <h1>

                        Snacks & Cold Drinks

                    </h1>

                    <p>

                        Enjoy instant delivery
                        on your favorite snacks.

                    </p>

                    <button>

                        Explore

                    </button>

                </div>

            </div>

            {{-- slide-3 --}}

            <div class="carousel-item">

                <img src="{{ asset('abc.jpg')}}"
                     class="hero-banner-image banner-contain" style="height: 300px; width:auto; border-radius:25px;"> 

            </div>

        </div>

    </div>

</section>