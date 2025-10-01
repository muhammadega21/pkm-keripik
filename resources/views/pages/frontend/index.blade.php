<x-frontend-layout :title="$title">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/frontend/product.css') }}">
        <link rel="stylesheet" href="{{ asset('css/frontend/category.css') }}">
    @endpush
    <section class="banner">
        <img src="{{ asset('images/banner.png') }}" alt="banner">
    </section>
    <section class="category-section">
        <div class="p-4 bg-white rounded-md mb-4 shadow-lg">
            <h3 class="title">Kategori</h3>
        </div>
        <div class="category-container">
            @forelse ($categories as $category)
                <a href="#" class="category-card">
                    <img src="{{ asset('storage/' . $category->image) }}" alt="Tawar">
                    <p>{{ $category->name }}</p>
                </a>
            @empty
                <p class="text-center">Tidak ada kategori</p>
            @endforelse
        </div>

    </section>
    <section class="recommended-product mx-4">
        <div class="p-4 bg-white rounded-md mb-4 shadow-lg">
            <h2 class="title">Rekomendasi</h2>
        </div>
        <div class="product-list recomended">
            @forelse ($products as $product)
                <div class="product-card">
                    <div class="product-image">
                        @if ($product->images->count() > 0)
                            <img src="{{ asset('storage/' . $product->images->first()->path) }}"
                                alt="{{ $product->name }}">
                        @else
                            <img src="{{ asset('images/no-image.png') }}" alt="{{ $product->name }}">
                        @endif
                    </div>
                    <div class="product-info">
                        <h3>{{ $product->name }}</h3>
                        <a href="#" class="product-category">{{ $product->category->name }}</a>
                        <p class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        <a href="{{ route('product.detail', $product->slug) }}" class="btn-detail">Lihat Detail</a>
                    </div>
                </div>
            @empty
                <p class="text-center">Tidak ada produk</p>
            @endforelse

        </div>
    </section>
</x-frontend-layout>
