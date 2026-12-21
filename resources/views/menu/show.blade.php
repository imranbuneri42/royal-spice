@extends('layouts.app')
@section('title', $food->name)
@section('content')
<section class="section" style="padding-top:9rem">
    <div class="container">
        <nav class="mb-4 small"><a href="{{ route('menu.index') }}">Menu</a> <span class="text-muted-soft">/</span> <a href="{{ route('menu.index', ['category' => $food->category->slug]) }}">{{ $food->category->name }}</a></nav>
        <div class="row g-5">
            <div class="col-lg-6" data-aos="zoom-in">
                <div class="img-frame {{ $food->is_available ? '' : 'unavailable' }}" style="aspect-ratio:1"><img src="{{ $food->image_url }}" alt="{{ $food->name }}" onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder.svg') }}'"></div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <span class="status-pill {{ $food->is_available ? 'ok' : 'no' }}">{{ $food->is_available ? 'Available' : 'Currently unavailable' }}</span>
                <h1 class="mt-3">{{ $food->name }}</h1>
                <div class="price fs-2 mb-3">PKR {{ number_format($food->final_price) }}@if($food->has_discount)<s>{{ number_format($food->price) }}</s>@endif</div>
                <p class="text-muted-soft">{{ $food->description }}</p>
                @if($food->ingredientList())
                    <h5 class="mt-4">Ingredients</h5>
                    <div class="d-flex flex-wrap gap-2 mb-4">@foreach($food->ingredientList() as $ing)<span class="cat-pill py-1">{{ $ing }}</span>@endforeach</div>
                @endif
                <form method="POST" action="{{ route('cart.add', $food) }}" class="add-to-cart-form d-flex flex-wrap gap-3 align-items-center">
                    @csrf
                    <div class="qty">
                        <button type="button" data-qty-step="-1" data-target="qty" aria-label="Decrease">&minus;</button>
                        <input id="qty" name="quantity" type="number" min="1" max="20" value="1" aria-label="Quantity">
                        <button type="button" data-qty-step="1" data-target="qty" aria-label="Increase">+</button>
                    </div>
                    <button type="submit" class="btn btn-gold btn-lg" @disabled(!$food->is_available)><i class="bi bi-bag-plus me-1"></i> Add to Cart</button>
                </form>
            </div>
        </div>
        @if($related->isNotEmpty())
            <div class="mt-5 pt-5">
                <x-section-title title="You may also like" />
                <div class="row g-4">@foreach($related as $r)<div class="col-md-6 col-lg-4" data-aos="fade-up"><x-food-card :food="$r" /></div>@endforeach</div>
            </div>
        @endif
    </div>
</section>
@endsection
