@extends('layouts.app')
@section('title', 'Order ' . $order->order_number)
@section('content')
<x-page-hero :title="'Order ' . $order->order_number" image="photo-1504674900247-0877df9cc836" />
<section class="section">
    <div class="container" style="max-width:860px">
        <div class="panel mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2"><h4 class="mb-0">Order status</h4><x-status-badge :status="$order->status" /></div>
            @if($order->status === 'cancelled')
                <p class="text-muted-soft mt-3 mb-0">This order was cancelled.</p>
            @else
                @php
                    $flow = $order->order_type === 'delivery'
                        ? ['pending','confirmed','preparing','ready','out_for_delivery','completed']
                        : ['pending','confirmed','preparing','ready','completed'];
                    $reached = array_search($order->status, $flow);
                @endphp
                <div class="progress-track">
                    @foreach($flow as $i => $s)
                        <div class="step {{ $reached !== false && $i <= $reached ? 'done' : '' }}"><div class="dot">{!! $reached !== false && $i <= $reached ? '<i class="bi bi-check"></i>' : '' !!}</div>{{ \App\Models\Order::STATUS_LABELS[$s] }}</div>
                    @endforeach
                </div>
            @endif
        </div>
        <div class="panel">
            <div class="row mb-3">
                <div class="col-md-6"><small class="text-muted-soft">Placed</small><div>{{ $order->created_at->format('d M Y, h:i A') }}</div></div>
                <div class="col-md-6"><small class="text-muted-soft">Type / Payment</small><div>{{ ucfirst(str_replace('_', ' ', $order->order_type)) }} / {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }} ({{ ucfirst($order->payment->status ?? 'unpaid') }})</div></div>
                @if($order->delivery_address)<div class="col-12 mt-2"><small class="text-muted-soft">Delivery address</small><div>{{ $order->delivery_address }}</div></div>@endif
            </div>
            @foreach($order->items as $item)<div class="summary-line"><span>{{ $item->quantity }} &times; {{ $item->food_name }}</span><span>PKR {{ number_format($item->line_total) }}</span></div>@endforeach
            <div class="summary-line"><span>Subtotal</span><span>PKR {{ number_format($order->subtotal) }}</span></div>
            <div class="summary-line"><span>Tax</span><span>PKR {{ number_format($order->tax) }}</span></div>
            <div class="summary-line total"><span>Total</span><span class="text-gold">PKR {{ number_format($order->total) }}</span></div>
        </div>
        <a href="{{ route('customer.orders') }}" class="d-inline-block mt-3">&larr; All orders</a>
    </div>
</section>
@endsection
