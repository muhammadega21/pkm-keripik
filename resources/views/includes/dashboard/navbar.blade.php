<nav class="navbar navbar-expand-lg " id="navbar-wrapper">
    <div class="container-fluid d-flex justify-content-between justify-content-md-end h-100">
        <i class="bi bi-list fs-1 d-md-none" id="menu-toggle"></i>
        <div class="d-flex align-items-center gap-4 h-100" id="nav-item-wrapper">
            <div class="nav-profile dropdown">
                <div class="nav-link d-flex gap-2 align-items-center" id="navbarDropdown" role="button"
                    data-bs-toggle="dropdown">
                    <img src="{{ Avatar::create(explode(' ', Auth::user()->name)[0])->toBase64() }}"
                        class="rounded-circle mr-2 profile-picture" width="35">Hi,
                    {{ explode(' ', Auth::user()->name)[0] }}
                </div>
                <div class="dropdown-menu mt-2">
                    <a href="{{ route('dashboard') }}" class="dropdown-item">Dashboard</a>
                    <a href="#" class="dropdown-item">Setting</a>
                    <div class="dropdown-divider"></div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item">Logout</button>
                    </form>
                </div>
            </div>
            <div class="nav-cart">
                <a href="#" class="nav-link d-inline-block mt-2">
                    @php
                        $cart = \App\Models\Cart::where('user_id', Auth::id())->first()?->items->count() ?? 0;
                    @endphp
                    @if ($cart > 0)
                        <img src="{{ asset('images/icon-cart-filled.svg') }}">
                        <div class="cart-badge">{{ $cart }}</div>
                    @else
                        <img src="{{ asset('images/icon-cart-empty.svg') }}">
                    @endif
                </a>
            </div>
        </div>
    </div>
</nav>
