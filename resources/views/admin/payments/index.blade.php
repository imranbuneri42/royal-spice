@extends('layouts.admin')
@section('title', 'Payments')
@section('content')
<div class="row g-3 mb-3">
    <div class="col-md-6"><div class="card-a"><div class="muted small">Paid</div><div class="fs-3 text-success">PKR {{ number_format($paidTotal) }}</div></div></div>
    <div class="col-md-6"><div class="card-a"><div class="muted small">Unpaid</div><div class="fs-3 text-warning">PKR {{ number_format($unpaidTotal) }}</div></div></div>
</div>
<div class="card-a">
    <form method="GET" class="d-flex gap-2 mb-3" style="max-width:360px"><select name="status" class="form-select"><option value="">All</option>@foreach(['unpaid','paid','refunded'] as $s)<option value="{{ $s }}" @selected($status === $s)>{{ ucfirst($s) }}</option>@endforeach</select><button class="btn btn-outline-gold">Filter</button></form>
    <div class="table-responsive"><table class="table table-a table-hover align-middle"><thead><tr><th>Order</th><th>Method</th><th>Amount</th><th>Paid at</th><th>Status</th></tr></thead><tbody>
    @forelse($payments as $p)
        <tr><td><a href="{{ route('admin.orders.show', $p->order_id) }}">{{ $p->order->order_number }}</a></td><td>{{ ucfirst(str_replace('_', ' ', $p->method)) }}</td><td>PKR {{ number_format($p->amount) }}</td><td class="muted">{{ $p->paid_at?->format('d M Y, h:i A') ?? '-' }}</td>
        <td><form method="POST" action="{{ route('admin.payments.update', $p) }}" class="d-flex gap-2">@csrf @method('PATCH')<select name="status" class="form-select form-select-sm" style="width:130px">@foreach(['unpaid','paid','refunded'] as $s)<option value="{{ $s }}" @selected($p->status === $s)>{{ ucfirst($s) }}</option>@endforeach</select><button class="btn btn-gold btn-sm">Save</button></form></td></tr>
    @empty<tr><td colspan="5" class="muted">No payments found.</td></tr>@endforelse
    </tbody></table></div>
    {{ $payments->links() }}
</div>
@endsection
