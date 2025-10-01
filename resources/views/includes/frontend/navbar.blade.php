@php
    $cart = \App\Models\Cart::where('user_id', Auth::id())->first();
@endphp

<header>
    <nav class="flex h-14 justify-between items-center bg-white px-4">
        <a href="{{ route('home') }}" class="logo w-14">
            <img src="{{ asset('images/logo2.png') }}" alt="Logo">
        </a>
        <div class="nav-menu flex gap-5">
            @auth
                <a href="{{ route('cart.index') }}" class="nav-item cart w-7">
                    <img src="{{ asset('images/cart.svg') }}" alt="cart">
                    @if ($cart)
                        <span class="cart-count">{{ $cart->items->count() }}</span>
                    @endif
                </a>
            @endauth
            <div>
                <button class="nav-item user-logo w-7 cursor-pointer" popovertarget="profile-menu"
                    style="anchor-name:--anchor-1">
                    <img src="{{ auth()->check() ? Avatar::create(explode(' ', Auth::user()->name)[0])->toBase64() : asset('images/user.png') }}"
                        alt="user">
                </button>
                <ul class="dropdown dropdown-end menu w-52 rounded-box bg-base-100 shadow-sm" popover id="profile-menu"
                    style="position-anchor:--anchor-1">
                    @guest
                        <li><a href="{{ route('login') }}">Login</a></li>
                    @endguest
                    @auth
                        @if (Auth::user()->role == 'admin')
                            <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        @endif
                        <li><a href="#">Profile</a></li>
                        <form action="{{ route('logout') }}" method="POST">
                            <li>
                                @csrf
                                <button type="submit">Logout</button>
                            </li>
                        </form>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
</header>
