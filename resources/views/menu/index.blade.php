@extends('layouts.app')
@section('title', 'Menu')
@section('content')
<x-page-hero title="Our Menu" subtitle="Prices in PKR. Add dishes to your cart and order for delivery or pickup." image="photo-1504674900247-0877df9cc836" />
<section class="section">
    <div class="container">
        <form id="menuSearch" method="GET" action="{{ route('menu.index') }}" class="search-box">
            <i class="bi bi-search"></i>
            @if($activeCategory)<input type="hidden" name="category" value="{{ $activeCategory }}">@endif
            <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Search dishes..." aria-label="Search dishes">
        </form>

        <div class="cat-pills mb-5" id="catPills">
            <a data-menu-link href="{{ route('menu.index', array_filter(['q' => $q])) }}" class="cat-pill {{ !$activeCategory ? 'active' : '' }}">All</a>
            @foreach($categories as $cat)
                <a data-menu-link href="{{ route('menu.index', array_filter(['category' => $cat->slug, 'q' => $q])) }}" class="cat-pill {{ $activeCategory === $cat->slug ? 'active' : '' }}">{{ $cat->name }}</a>
            @endforeach
        </div>

        <div id="menu-grid">
            <div class="row g-4">
                @forelse($foods as $food)
                    <div class="col-md-6 col-lg-4 col-xl-3 menu-item-in" style="animation-delay:{{ ($loop->index % 8) * .05 }}s"><x-food-card :food="$food" /></div>
                @empty
                    <div class="col-12 text-center py-5"><i class="bi bi-search text-gold fs-1"></i><h4 class="mt-3">No dishes found</h4><p class="text-muted-soft">Try a different search or choose another category.</p></div>
                @endforelse
            </div>
            <div class="mt-5 d-flex justify-content-center">{{ $foods->links() }}</div>
        </div>
    </div>
</section>
@endsection
