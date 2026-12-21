@extends('layouts.app')
@section('title', 'Order Placed')
@section('content')
<section class="section" style="padding-top:10rem">
    <div class="container" style="max-width:720px">
        <div class="panel text-center" data-aos="zoom-in">
            <i class="bi bi-check-circle text-gold" style="font-size:4rem"></i>
            <h1 class="mt-2">Order received</h1>
            <p class="text-muted-soft">Thank you, {{ $order->customer_name }}. Your order number is <strong class="text-gold">{{ $order->order_number }}</strong>.</p>
            <div class="text-start mt-4">
                @foreach($order->items as $item)<div class="summary-line"><span>{{ $item->quantity }} &times; {{ $item->food_name }}</span><span>PKR {{ number_format($item->line_total) }}</span></div>@endforeach
                <div class="summary-line"><span>Tax</span><span>PKR {{ number_format($order->tax) }}</span></div>
                <div class="summary-line total"><span>Total ({{ $order->payment_method === 'cod' ? 'Cash on Delivery' : 'Cash at Restaurant' }})</span><span class="text-gold">PKR {{ number_format($order->total) }}</span></div>
            </div>
            <div class="mt-4 d-flex gap-2 justify-content-center flex-wrap">
                @auth<a href="{{ route('customer.orders.show', $order) }}" class="btn btn-gold">Track Order</a>@endauth
                <a href="{{ route('menu.index') }}" class="btn btn-outline-gold">Continue Browsing</a>
            </div>
        </div>
    </div>
</section>
@endsection
