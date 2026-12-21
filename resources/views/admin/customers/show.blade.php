@extends('layouts.admin')
@section('title', $customer->name)
@section('content')
<div class="row g-3">
    <div class="col-lg-4"><div class="card-a"><h5>Profile</h5><p class="mb-1">{{ $customer->email }}</p><p class="mb-1">{{ $customer->phone ?: 'No phone' }}</p><p class="mb-1 muted">{{ $customer->address ?: 'No address' }}</p><p class="mb-0 muted">Joined {{ $customer->created_at->format('d M Y') }}</p></div></div>
    <div class="col-lg-8">
        <div class="card-a mb-3"><h5>Recent orders</h5>
            <table class="table table-a align-middle mb-0"><tbody>@forelse($orders as $o)<tr><td><a href="{{ route('admin.orders.show', $o) }}">{{ $o->order_number }}</a></td><td>PKR {{ number_format($o->total) }}</td><td><x-status-badge :status="$o->status" /></td><td class="muted">{{ $o->created_at->format('d M Y') }}</td></tr>@empty<tr><td class="muted">No orders.</td></tr>@endforelse</tbody></table></div>
        <div class="card-a"><h5>Reservations</h5>
            <table class="table table-a align-middle mb-0"><tbody>@forelse($reservations as $r)<tr><td>{{ $r->reservation_date->format('d M Y') }}</td><td>{{ \Carbon\Carbon::parse($r->reservation_time)->format('h:i A') }}</td><td>{{ $r->guests }} guests</td><td>{{ ucfirst($r->status) }}</td></tr>@empty<tr><td class="muted">No reservations.</td></tr>@endforelse</tbody></table></div>
    </div>
</div>
<a href="{{ route('admin.customers.index') }}" class="d-inline-block mt-3">&larr; All customers</a>
@endsection
