<div id="sidebar-wrapper">
    <div class="sidebar-heading text-center py-4">
        <a href="{{ route('dashboard') }}" class="text-decoration-none">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-50">
        </a>
    </div>
    <div class="list-group list-group-flush">
        <a href="{{ route('dashboard') }}"
            class="list-group-item {{ Route::is('dashboard') ? 'active' : '' }} list-group-item-action">
            Dashboard</a>
        <a href="{{ route('category.index') }}"
            class="list-group-item {{ Route::is('category*') ? 'active' : '' }} list-group-item-action">Kategori</a>
        <a href="{{ route('product.index') }}"
            class="list-group-item {{ Route::is('product*') ? 'active' : '' }} list-group-item-action">Produk</a>
        <a href="{{ route('order.index') }}"
            class="list-group-item {{ Route::is('order*') ? 'active' : '' }} list-group-item-action">Pesanan</a>
        <a href="{{ route('report.index') }}"
            class="list-group-item {{ Route::is('report*') ? 'active' : '' }} list-group-item-action">Laporan</a>
        {{-- <a href="#" class="list-group-item list-group-item-action">Pengaturan Toko</a> --}}
        <a href="{{ route('be_profile.index') }}"
            class="list-group-item {{ Route::is('be_profile*') ? 'active' : '' }} list-group-item-action">Pengaturan
            Akun</a>
    </div>
</div>
