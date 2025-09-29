<div class="bottom-navigation">
    <ul class="flex justify-around w-full">
        <li class="w-6 text-sm {{ Route::is('home') ? 'active' : '' }}"><a href="{{ route('home') }}"
                class="inline-flex flex-col w-full items-center"><img src="{{ asset('images/home.svg') }}"
                    alt="Home">Beranda</a>
        </li>
        <li class="w-6 text-sm"><a href="#" class="inline-flex flex-col w-full items-center"><img
                    src="{{ asset('images/product.svg') }}" alt="Product">Produk</a></li>
        <li class="w-6 text-sm {{ Route::is('fe_order.index') ? 'active' : '' }}"><a
                href="{{ route('fe_order.index') }}" class="inline-flex flex-col w-full items-center"><img
                    src="{{ asset('images/order.svg') }}" alt="Order">Pesanan</a>
        </li>
        <li class="w-6 text-sm"><a href="#" class="inline-flex flex-col w-full items-center"><img
                    src="{{ asset('images/profile.svg') }}" alt="Profile">Profile</a></li>
    </ul>
</div>
