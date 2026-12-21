@extends('layouts.app')
@section('title', 'Order History')
@section('content')
<x-page-hero title="Order History" image="photo-1504674900247-0877df9cc836" />
<section class="section">
    <div class="container">
        <div class="panel">
            @if($orders->isEmpty())
                <div class="text-center py-4"><p class="text-muted-soft">You have not placed any orders yet.</p><a href="{{ route('menu.index') }}" class="btn btn-gold">Order Now</a></div>
            @else
                <div class="table-responsive">
                    <table class="table table-rs align-middle">
                        <thead><tr><th>Order</th><th>Date</th><th>Items</th><th>Total</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                        @foreach($orders as $o)
                            <tr><td>{{ $o->order_number }}</td><td>{{ $o->created_at->format('d M Y, h:i A') }}</td><td>{{ $o->items_count }}</td><td>PKR {{ number_format($o->total) }}</td><td><x-status-badge :status="$o->status" /></td><td><a href="{{ route('customer.orders.show', $o) }}" class="btn btn-outline-gold btn-sm">View</a></td></tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $orders->links() }}
            @endif
        </div>
    </div>
</section>
@endsection
