@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="row g-3 mb-4">
    @foreach([['Total Revenue', 'PKR ' . number_format($stats['revenue']), 'bi-cash-stack'], ['Total Orders', $stats['orders'], 'bi-bag'], ['Total Customers', $stats['customers'], 'bi-people'], ['Total Reservations', $stats['reservations'], 'bi-calendar-check'], ['Pending Orders', $stats['pending'], 'bi-hourglass-split'], ['Completed Orders', $stats['completed'], 'bi-check2-circle']] as [$l, $v, $i])
        <div class="col-sm-6 col-xl-4"><div class="card-a stat-card" style="animation-delay:{{ $loop->index * .06 }}s"><div class="ico"><i class="bi {{ $i }}"></i></div><div><div class="muted small">{{ $l }}</div><div class="num">{{ $v }}</div></div></div></div>
    @endforeach
</div>
<div class="row g-3 mb-4">
    <div class="col-lg-8"><div class="card-a"><h5>Monthly Revenue (completed orders)</h5><div style="height:300px"><canvas id="revenueChart" data-chart='@json(["labels" => $labels, "values" => $values])'></canvas></div></div></div>
    <div class="col-lg-4"><div class="card-a h-100"><h5>Popular Food Items</h5>
        @forelse($popularFoods as $p)<div class="d-flex justify-content-between border-bottom py-2" style="border-color:var(--line)!important"><span>{{ $p->food_name }}</span><span class="text-warning">{{ $p->qty }} sold</span></div>@empty<p class="muted mb-0">No sales yet.</p>@endforelse
    </div></div>
</div>
<div class="row g-3">
    <div class="col-lg-7"><div class="card-a"><div class="d-flex justify-content-between"><h5>Recent Orders</h5><a href="{{ route('admin.orders.index') }}" class="small">View all</a></div>
        <div class="table-responsive"><table class="table table-a table-hover align-middle mb-0"><thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead><tbody>
        @forelse($recentOrders as $o)<tr><td><a href="{{ route('admin.orders.show', $o) }}">{{ $o->order_number }}</a></td><td>{{ $o->customer_name }}</td><td>PKR {{ number_format($o->total) }}</td><td><x-status-badge :status="$o->status" /></td></tr>@empty<tr><td colspan="4" class="muted">No orders yet.</td></tr>@endforelse
        </tbody></table></div></div></div>
    <div class="col-lg-5"><div class="card-a"><h5>Recent Customers</h5>
        @forelse($recentCustomers as $c)<div class="d-flex justify-content-between py-2"><span>{{ $c->name }}<br><small class="muted">{{ $c->email }}</small></span><small class="muted">{{ $c->created_at->diffForHumans() }}</small></div>@empty<p class="muted mb-0">No customers yet.</p>@endforelse
    </div></div>
</div>
@endsection
