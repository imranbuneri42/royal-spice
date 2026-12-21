@extends('layouts.admin')
@section('title', 'Order ' . $order->order_number)
@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card-a mb-3">
            <h5>Items</h5>
            <table class="table table-a align-middle"><thead><tr><th>Item</th><th>Price</th><th>Qty</th><th class="text-end">Total</th></tr></thead><tbody>
            @foreach($order->items as $i)<tr><td>{{ $i->food_name }}</td><td>PKR {{ number_format($i->price) }}</td><td>{{ $i->quantity }}</td><td class="text-end">PKR {{ number_format($i->line_total) }}</td></tr>@endforeach
            </tbody><tfoot>
                <tr><td colspan="3" class="text-end muted">Subtotal</td><td class="text-end">PKR {{ number_format($order->subtotal) }}</td></tr>
                <tr><td colspan="3" class="text-end muted">Tax</td><td class="text-end">PKR {{ number_format($order->tax) }}</td></tr>
                <tr><td colspan="3" class="text-end"><strong>Total</strong></td><td class="text-end text-warning"><strong>PKR {{ number_format($order->total) }}</strong></td></tr>
            </tfoot></table>
        </div>
        <div class="card-a"><h5>Customer</h5>
            <p class="mb-1">{{ $order->customer_name }} &middot; {{ $order->phone }} &middot; {{ $order->email }}</p>
            @if($order->delivery_address)<p class="mb-1"><i class="bi bi-geo-alt"></i> {{ $order->delivery_address }}</p>@endif
            @if($order->notes)<p class="mb-0 muted">Notes: {{ $order->notes }}</p>@endif
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-a mb-3">
            <h5>Update status</h5>
            <p>Current: <x-status-badge :status="$order->status" /></p>
            <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="vstack gap-2">
                @csrf @method('PATCH')
                <select name="status" class="form-select">@foreach(\App\Models\Order::STATUS_LABELS as $k => $l)<option value="{{ $k }}" @selected($order->status === $k)>{{ $l }}</option>@endforeach</select>
                <button class="btn btn-gold">Update Status</button>
            </form>
        </div>
        <div class="card-a"><h5>Details</h5>
            <p class="mb-1 muted">Type: <span class="text-white">{{ ucfirst(str_replace('_', ' ', $order->order_type)) }}</span></p>
            <p class="mb-1 muted">Payment: <span class="text-white">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }} ({{ ucfirst($order->payment->status ?? 'unpaid') }})</span></p>
            <p class="mb-0 muted">Placed: <span class="text-white">{{ $order->created_at->format('d M Y, h:i A') }}</span></p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="d-inline-block mt-3">&larr; All orders</a>
    </div>
</div>
@endsection
