<section class="category-section mb-4">

    <div class="section-header">
        <h5>Shop by Category</h5>
        <a href="#">See all</a>
    </div>

    <div class="categories-grid">

        @foreach($categories as $category)

            <a href="{{ route('category.page',$category->slug) }}" class="category-item text-decoration-none">

                <div class="category-image-wrapper">
                    <img src="{{ asset('categories/'.$category->image) }}"
                         class="category-image"
                         alt="{{ $category->name }}">
                </div>

                <div class="category-title">
                    {{ $category->name }}
                </div>

            </a>

        @endforeach

    </div>

</section>