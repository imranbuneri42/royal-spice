<nav class="navbar navbar-expand-lg navbar-rs fixed-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">{{ $site['restaurant_name'] }}</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('menu.*') ? 'active' : '' }}" href="{{ route('menu.index') }}">Menu</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('reservation.*') ? 'active' : '' }}" href="{{ route('reservation.create') }}">Reservation</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a></li>
            </ul>
            <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                <a href="{{ route('cart.index') }}" class="cart-link" aria-label="Cart">
                    <i class="bi bi-bag"></i>
                    <span class="cart-badge {{ $cartCount ? '' : 'd-none' }}" id="cartBadge">{{ $cartCount }}</span>
                </a>
                @auth
                    <div class="dropdown">
                        <a href="#" class="btn btn-outline-gold btn-sm dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-person"></i> {{ \Illuminate\Support\Str::words(auth()->user()->name, 1, '') }}</a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                            @if(auth()->user()->isCustomer())
                                <li><a class="dropdown-item" href="{{ route('profile.show') }}">My Profile</a></li>
                                <li><a class="dropdown-item" href="{{ route('customer.orders') }}">Order History</a></li>
                            @else
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Admin Panel</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li><form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item" data-no-spinner>Logout</button></form></li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-gold btn-sm">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-gold btn-sm">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
