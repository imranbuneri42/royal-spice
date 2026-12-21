@extends('layouts.app')
@section('title', 'Fine Dining & Online Ordering')

@section('content')
{{-- HERO --}}
<section class="hero">
    <div class="hero-bg" style="background-image:url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1920&q=70')"></div>
    <div class="container">
        <div class="col-lg-7">
            <span class="hero-kicker hero-fade">{{ $site['opening_hours'] }}</span>
            <h1>
                <span class="reveal-line"><span>{{ $site['restaurant_name'] }}</span></span>
                <span class="reveal-line"><span class="text-gold">{{ $site['tagline'] }}</span></span>
            </h1>
            <p class="lead hero-fade">Slow-cooked recipes, fresh ingredients and a dining room built for long evenings. Order for delivery, or reserve your table.</p>
            <div class="d-flex flex-wrap gap-3 mt-4 hero-fade">
                <a href="{{ route('reservation.create') }}" class="btn btn-gold btn-lg">Book a Table</a>
                <a href="{{ route('menu.index') }}" class="btn btn-outline-gold btn-lg">Explore Menu</a>
            </div>
        </div>
    </div>
    <div class="float-badge b1"><i class="bi bi-fire text-gold me-2"></i>Cooked fresh to order</div>
    <div class="float-badge b2"><i class="bi bi-truck text-gold me-2"></i>Delivery &amp; pickup</div>
    <div class="scroll-cue"></div>
</section>

{{-- ABOUT --}}
<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="img-frame" style="aspect-ratio:5/4"><img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1000&q=70" alt="Restaurant dining room" loading="lazy"></div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <x-section-title title="A table worth coming back to" />
                <p class="text-muted-soft">We started with a simple idea: serve food the way it is cooked at home on special occasions, with the care of a professional kitchen. Our chefs build each dish from scratch, from the spice blends to the desserts.</p>
                <p class="text-muted-soft">Whether you are booking a family dinner or ordering a pizza for the evening, you get the same standards.</p>
                <a href="{{ route('about') }}" class="btn btn-outline-gold mt-2">Our Story</a>
            </div>
        </div>
    </div>
</section>

{{-- POPULAR DISHES --}}
<section class="section bg-char">
    <div class="container">
        <x-section-title title="Popular Dishes" subtitle="The plates our guests order again and again." :center="true" />
        <div class="row g-4">
            @forelse($popular as $food)
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}"><x-food-card :food="$food" /></div>
            @empty
                <p class="text-center text-muted-soft">Dishes will appear here once the menu is added.</p>
            @endforelse
        </div>
        <div class="text-center mt-5"><a href="{{ route('menu.index') }}" class="btn btn-gold">View Full Menu</a></div>
    </div>
</section>

{{-- SPECIAL OFFERS --}}
@if($offers->isNotEmpty())
<section class="section">
    <div class="container">
        <x-section-title title="Special Offers" subtitle="Limited-time prices on guest favourites." :center="true" />
        <div class="row g-4">
            @foreach($offers as $food)
                <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 100 }}"><x-food-card :food="$food" /></div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- STATS --}}
<section class="section stats">
    <div class="container">
        <div class="row g-4 text-center">
            @foreach([['Happy Customers', $stats['customers'], 'bi-people'], ['Orders Served', $stats['orders'], 'bi-bag-check'], ['Dishes on Menu', $stats['dishes'], 'bi-egg-fried'], ['Table Reservations', $stats['reservations'], 'bi-calendar-check'], ['Years of Experience', (int) $site['years_experience'], 'bi-award']] as [$label, $num, $icon])
                <div class="col-6 col-md-4 col-lg" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                    <i class="bi {{ $icon }} text-gold fs-3"></i>
                    <div class="stat-num" data-count="{{ $num }}">0</div>
                    <div class="text-muted-soft">{{ $label }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- TESTIMONIALS --}}
@if($reviews->isNotEmpty())
<section class="section">
    <div class="container">
        <x-section-title title="What Guests Say" :center="true" />
        <div class="row g-4">
            @foreach($reviews as $review)
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                    <div class="rs-card testimonial">
                        <div class="stars mb-2">@for($i = 0; $i < $review->rating; $i++)<i class="bi bi-star-fill"></i>@endfor</div>
                        <p>&ldquo;{{ $review->comment }}&rdquo;</p>
                        <strong class="text-gold">{{ $review->user->name }}</strong>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- GALLERY --}}
<section class="section bg-char">
    <div class="container">
        <x-section-title title="From Our Kitchen & Dining Room" :center="true" />
        <div class="row g-3">
            @foreach(['1555396273-367ea4eb4db5','1513104890138-7c749659a591','1544025162-d76694265947','1578985545062-69928b1d9587','1568901346375-23c9450c58cd','1414235077428-338989a2e8c0'] as $g)
                <div class="col-6 col-md-4" data-aos="zoom-in" data-aos-delay="{{ ($loop->index % 3) * 80 }}">
                    <div class="gallery-item"><img src="https://images.unsplash.com/photo-{{ $g }}?auto=format&fit=crop&w=700&q=65" alt="Gallery image {{ $loop->iteration }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder.svg') }}'"></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA + CONTACT --}}
<section class="section cta-band">
    <div class="container" data-aos="fade-up">
        <h2 class="mb-3">Your table is waiting</h2>
        <p class="text-muted-soft mb-4">Reserve online in under a minute.</p>
        <a href="{{ route('reservation.create') }}" class="btn btn-gold btn-lg">Reserve Now</a>
    </div>
</section>
<section class="section">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4" data-aos="fade-up"><i class="bi bi-geo-alt text-gold fs-2"></i><h5 class="mt-2">Address</h5><p class="text-muted-soft">{{ $site['address'] }}</p></div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100"><i class="bi bi-telephone text-gold fs-2"></i><h5 class="mt-2">Call or Email</h5><p class="text-muted-soft">{{ $site['phone'] }}<br>{{ $site['email'] }}</p></div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200"><i class="bi bi-clock text-gold fs-2"></i><h5 class="mt-2">Opening Hours</h5><p class="text-muted-soft">{{ $site['opening_hours'] }}</p></div>
        </div>
    </div>
</section>
@endsection
