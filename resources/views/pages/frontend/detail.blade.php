<x-frontend-layout :title="$title">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/frontend/detail.css') }}">
        <link rel="stylesheet" href="{{ asset('css/frontend/product.css') }}">
    @endpush
    <section class="bg-white rounded-lg shadow-md overflow-hidden m-4">
        <!-- Gallery -->
        <div class="mb-4">
            <!-- Gambar Utama -->
            <div class="main-image mb-3">
                @if ($product->images->count() == 0)
                    <img id="mainImage" src="{{ asset('images/no-image.png') }}" alt="{{ $product->name }}"
                        class="w-full h-full object-cover">
                @else
                    <img id="mainImage" src="{{ asset('storage/' . $product->images->first()->path) }}"
                        alt="{{ $product->name }}" class="w-full h-full object-cover">
                @endif
            </div>

            <!-- Thumbnail -->
            <div class="thumbnail-image flex px-3 gap-3 justify-start sm:justify-center overflow-x-auto">
                @if ($product->images->count() == 0)
                    <img src="{{ asset('images/no-image.png') }}"
                        class="thumb w-28 h-24 object-cover rounded-md cursor-pointer border-2 border-transparent"
                        alt="{{ $product->name }}">
                @else
                    @foreach ($product->images as $image)
                        <img src="{{ asset('storage/' . $image->path) }}"
                            class="thumb w-28 h-24 object-cover rounded-md cursor-pointer border-2 {{ $image->id == $product->images->first()->id ? 'border-[var(--primary-color)]' : 'border-transparent' }}"
                            alt="{{ $image->name }}">
                    @endforeach
                @endif
            </div>
        </div>

        <!-- Info Produk -->
        <div class="py-2 px-4 mb-3">
            <div class="flex justify-between">
                <div>
                    <h1 class="text-2xl font-bold mb-2">{{ $product->name }}</h1>
                    <p class="text-xl font-semibold text-[var(--primary-color)] mb-3">
                        Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                </div>
                <div>
                    @guest
                        <a href="{{ route('login') }}"
                            class="hidden sm:flex items-center gap-2 bg-[var(--primary-color)] text-white text-sm px-4 py-2 rounded-sm font-semibold cursor-pointer hover:bg-[#c40200] transition">
                            <img src="/images/cart-plus-white.svg" alt="cart-plus" class="w-6">
                            Masukkan Keranjang
                        </a>
                    @endguest
                    @auth
                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <button
                                class="hidden sm:flex items-center gap-2 bg-[var(--primary-color)] text-white text-sm px-4 py-2 rounded-sm font-semibold cursor-pointer hover:bg-[#c40200] transition">
                                <img src="/images/cart-plus-white.svg" alt="cart-plus" class="w-6">
                                Masukkan Keranjang
                            </button>
                        </form>
                    @endauth
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="description mb-4">
                {!! $product->description !!}
            </div>

            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                @guest
                    <a href="{{ route('login') }}"
                        class="sm:hidden flex w-full justify-center items-center gap-2 bg-[var(--primary-color)] text-white text-sm px-4 py-3 rounded-sm font-semibold cursor-pointer hover:bg-[#c40200] transition">
                        <img src="/images/cart-plus-white.svg" alt="cart-plus" class="w-6">
                        Masukkan Keranjang
                    </a>
                @endguest
                @auth
                    <button
                        class="sm:hidden flex w-full justify-center items-center gap-2 bg-[var(--primary-color)] text-white text-sm px-4 py-3 rounded-sm font-semibold cursor-pointer hover:bg-[#c40200] transition">
                        <img src="/images/cart-plus-white.svg" alt="cart-plus" class="w-6">
                        Masukkan Keranjang
                    </button>
                @endauth
            </form>
            <div class="mt-6 border-t pt-4">
                <h2 class="text-lg font-semibold mb-3">Spesifikasi
                    Produk</h2>
                <ul class="space-y-2 text-gray-700 text-sm">
                    <li><span class="font-medium">Berat:</span> {{ $product->weight ?? '-' }}</li>
                    <li><span class="font-medium">Bahan:</span> {{ $product->ingredients ?? '-' }}</li>
                    <li><span class="font-medium">Rasa:</span> {{ $product->taste ?? '-' }}</li>
                    <li><span class="font-medium">Asal Produk:</span> {{ $product->origin ?? '-' }}</li>
                    <li><span class="font-medium">Stok:</span> {{ $product->stock > 0 ? 'Tersedia' : 'Habis' }}</li>

                </ul>
            </div>

        </div>
    </section>
    <section class="other-product mx-4">
        <div class="p-4 bg-white rounded-md mb-4 shadow-lg">
            <h2 class="title">Produk Lain</h2>
        </div>
        <div class="product-list other">
            @forelse ($randomProducts as  $product)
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
