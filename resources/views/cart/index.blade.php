@extends('layouts.app')
@section('title', 'Your Cart')
@section('content')
<x-page-hero title="Your Cart" image="photo-1504674900247-0877df9cc836" />
<section class="section">
    <div class="container">
        @if($cart['items']->isEmpty())
            <div class="text-center py-5"><i class="bi bi-bag text-gold" style="font-size:3.5rem"></i><h3 class="mt-3">Your cart is empty</h3><p class="text-muted-soft">Add a few dishes from the menu to get started.</p><a href="{{ route('menu.index') }}" class="btn btn-gold">Browse Menu</a></div>
        @else
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="panel py-2">
                    @foreach($cart['items'] as $item)
                        <div class="cart-row" style="animation-delay:{{ $loop->index * .06 }}s">
                            <img src="{{ $item->food->image_url }}" alt="{{ $item->food->name }}" onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder.svg') }}'">
                            <div class="flex-grow-1">
                                <h5 class="mb-1"><a href="{{ route('menu.show', $item->food) }}" class="text-white">{{ $item->food->name }}</a></h5>
                                <div class="text-gold">PKR {{ number_format($item->food->final_price) }}</div>
                            </div>
                            <div class="qty">
                                <form method="POST" action="{{ route('cart.update', $item->id) }}" data-no-spinner>@csrf @method('PATCH')<input type="hidden" name="quantity" value="{{ max(1, $item->quantity - 1) }}"><button aria-label="Decrease" @disabled($item->quantity <= 1)>&minus;</button></form>
                                <span>{{ $item->quantity }}</span>
                                <form method="POST" action="{{ route('cart.update', $item->id) }}" data-no-spinner>@csrf @method('PATCH')<input type="hidden" name="quantity" value="{{ min(20, $item->quantity + 1) }}"><button aria-label="Increase" @disabled($item->quantity >= 20)>+</button></form>
                            </div>
                            <div class="fw-medium" style="min-width:100px;text-align:right">PKR {{ number_format($item->food->final_price * $item->quantity) }}</div>
                            <form method="POST" action="{{ route('cart.remove', $item->id) }}" class="remove-form" data-no-spinner>@csrf @method('DELETE')<button class="btn btn-sm text-danger-soft" aria-label="Remove {{ $item->food->name }}"><i class="bi bi-trash"></i></button></form>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-4">
                <div class="panel">
                    <h4 class="mb-3">Order Summary</h4>
                    <div class="summary-line"><span>Subtotal ({{ $cart['count'] }} items)</span><span>PKR {{ number_format($cart['subtotal']) }}</span></div>
                    <div class="summary-line"><span>Tax ({{ rtrim(rtrim(number_format($cart['tax_percent'], 2), '0'), '.') }}%)</span><span>PKR {{ number_format($cart['tax']) }}</span></div>
                    <div class="summary-line total"><span>Grand Total</span><span class="text-gold">PKR {{ number_format($cart['total']) }}</span></div>
                    <a href="{{ route('checkout.index') }}" class="btn btn-gold w-100 mt-3">Proceed to Checkout</a>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
