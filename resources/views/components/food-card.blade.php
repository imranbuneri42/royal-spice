@props(['food'])
<div class="rs-card food-card {{ $food->is_available ? '' : 'unavailable' }}">
    <a href="{{ route('menu.show', $food) }}" class="thumb d-block">
        <img src="{{ $food->image_url }}" alt="{{ $food->name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder.svg') }}'">
        <span class="tag">{{ $food->category->name }}</span>
        @if($food->has_discount)<span class="sale">Offer</span>@endif
    </a>
    <div class="body">
        <h5><a href="{{ route('menu.show', $food) }}">{{ $food->name }}</a></h5>
        <p>{{ \Illuminate\Support\Str::limit($food->description, 70) }}</p>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="price">PKR {{ number_format($food->final_price) }}@if($food->has_discount)<s>{{ number_format($food->price) }}</s>@endif</span>
            <span class="status-pill {{ $food->is_available ? 'ok' : 'no' }}">{{ $food->is_available ? 'Available' : 'Unavailable' }}</span>
        </div>
        <form method="POST" action="{{ route('cart.add', $food) }}" class="add-to-cart-form">
            @csrf
            <button type="submit" class="btn btn-gold w-100" @disabled(!$food->is_available)><i class="bi bi-bag-plus me-1"></i> Add to Cart</button>
        </form>
    </div>
</div>
