<footer class="footer">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <h3 class="text-gold">{{ $site['restaurant_name'] }}</h3>
                <p class="text-muted-soft">{{ $site['tagline'] }}. Fine ingredients, careful cooking and a table waiting for you.</p>
                <div class="social">
                    @if($site['facebook'])<a href="{{ $site['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>@endif
                    @if($site['instagram'])<a href="{{ $site['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>@endif
                    @if($site['twitter'])<a href="{{ $site['twitter'] }}" target="_blank" rel="noopener" aria-label="X"><i class="bi bi-twitter-x"></i></a>@endif
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Explore</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('menu.index') }}">Menu</a></li>
                    <li><a href="{{ route('reservation.create') }}">Book a Table</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Account</h5>
                <ul class="list-unstyled">
                    @auth
                        @if(auth()->user()->isCustomer())
                            <li><a href="{{ route('profile.show') }}">Profile</a></li>
                            <li><a href="{{ route('customer.orders') }}">My Orders</a></li>
                        @endif
                    @else
                        <li><a href="{{ route('login') }}">Login</a></li>
                        <li><a href="{{ route('register') }}">Register</a></li>
                    @endauth
                    <li><a href="{{ route('cart.index') }}">Cart</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h5>Visit Us</h5>
                <p class="mb-1"><i class="bi bi-geo-alt text-gold me-2"></i>{{ $site['address'] }}</p>
                <p class="mb-1"><i class="bi bi-telephone text-gold me-2"></i>{{ $site['phone'] }}</p>
                <p class="mb-1"><i class="bi bi-envelope text-gold me-2"></i>{{ $site['email'] }}</p>
                <p class="mb-0"><i class="bi bi-clock text-gold me-2"></i>{{ $site['opening_hours'] }}</p>
            </div>
        </div>
        <hr class="border-secondary mt-5">
        <p class="text-center text-muted-soft small mb-0">&copy; {{ date('Y') }} {{ $site['restaurant_name'] }}. All rights reserved.</p>
    </div>
</footer>
