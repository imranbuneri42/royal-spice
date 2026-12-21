@extends('layouts.app')
@section('title', 'About Us')
@section('content')
<x-page-hero title="About Us" :subtitle="'The people, the recipes and the room behind ' . $site['restaurant_name'] . '.'" image="photo-1555396273-367ea4eb4db5" />

<section class="section">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <x-section-title title="Our Story" />
                <p class="text-muted-soft">{{ $site['restaurant_name'] }} began as a family kitchen with a handful of tables. Over {{ $site['years_experience'] }} years we have grown, but the way we cook has stayed the same: fresh produce every morning, spices ground in-house and nothing served that we would not eat ourselves.</p>
                <p class="text-muted-soft">Today the dining room seats guests for celebrations and quiet dinners, and our delivery kitchen keeps the same standard for orders that go out the door.</p>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="img-frame" style="aspect-ratio:4/3"><img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1000&q=70" alt="Restaurant interior" loading="lazy"></div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-char">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6" data-aos="fade-up"><div class="rs-card p-4 h-100"><div class="feature-icon"><i class="bi bi-bullseye"></i></div><h3>Our Mission</h3><p class="text-muted-soft mb-0">To serve honest, beautifully prepared food at a fair price and to make every guest feel looked after.</p></div></div>
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="100"><div class="rs-card p-4 h-100"><div class="feature-icon"><i class="bi bi-eye"></i></div><h3>Our Vision</h3><p class="text-muted-soft mb-0">To be the city's most trusted restaurant, known for consistency, hospitality and food worth travelling for.</p></div></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <x-section-title title="Meet Our Chefs" subtitle="The team that runs the kitchen." :center="true" />
        <div class="row g-4">
            @foreach([['Chef Imran Malik','Executive Chef','photo-1577219491135-ce391730fb2c'],['Chef Hina Farooq','Pastry Chef','photo-1583394838336-acd977736f90'],['Chef Usman Tariq','Head of Grill','photo-1566554273541-37a9ca77b91f']] as [$n,$r,$img])
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="rs-card chef-card text-center">
                        <div class="overflow-hidden"><img src="https://images.unsplash.com/{{ $img }}?auto=format&fit=crop&w=600&q=65" alt="{{ $n }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder.svg') }}'"></div>
                        <div class="p-3"><h4 class="mb-0">{{ $n }}</h4><span class="text-gold">{{ $r }}</span></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section bg-char">
    <div class="container">
        <x-section-title title="Why Choose Us" :center="true" />
        <div class="row g-4">
            @foreach([['bi-basket','Fresh Ingredients','Bought daily from trusted suppliers.'],['bi-fire','Made to Order','Every plate is cooked when you order it.'],['bi-truck','Reliable Delivery','Hot food, packed carefully, on time.'],['bi-calendar-heart','Easy Reservations','Pick a date and time and your table is held.']] as [$ic,$t,$d])
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}"><div class="rs-card p-4 text-center"><div class="feature-icon mx-auto"><i class="bi {{ $ic }}"></i></div><h5>{{ $t }}</h5><p class="text-muted-soft mb-0">{{ $d }}</p></div></div>
            @endforeach
        </div>
    </div>
</section>
@endsection
