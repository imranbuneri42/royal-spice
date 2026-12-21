@extends('layouts.admin')
@section('title', 'Orders')
@section('content')
<div class="card-a">
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4"><input name="q" value="{{ $q }}" class="form-control" placeholder="Order no., name or phone"></div>
        <div class="col-md-3"><select name="status" class="form-select"><option value="">All statuses</option>@foreach(\App\Models\Order::STATUS_LABELS as $k => $l)<option value="{{ $k }}" @selected($status === $k)>{{ $l }}</option>@endforeach</select></div>
        <div class="col-auto"><button class="btn btn-outline-gold">Filter</button></div>
    </form>
    <div class="table-responsive"><table class="table table-a table-hover align-middle"><thead><tr><th>Order</th><th>Customer</th><th>Type</th><th>Total</th><th>Placed</th><th>Status</th><th></th></tr></thead><tbody>
    @forelse($orders as $o)
        <tr><td>{{ $o->order_number }}</td><td>{{ $o->customer_name }}<br><small class="muted">{{ $o->phone }}</small></td><td>{{ ucfirst(str_replace('_', ' ', $o->order_type)) }}</td><td>PKR {{ number_format($o->total) }}</td><td>{{ $o->created_at->format('d M, h:i A') }}</td><td><x-status-badge :status="$o->status" /></td><td><a href="{{ route('admin.orders.show', $o) }}" class="btn btn-outline-gold btn-sm">Manage</a></td></tr>
    @empty<tr><td colspan="7" class="muted">No orders found.</td></tr>@endforelse
    </tbody></table></div>
    {{ $orders->links() }}
</div>
@endsection
