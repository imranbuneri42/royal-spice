@extends('layouts.admin')
@section('title', 'Sales Reports')
@section('content')
<div class="card-a mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label">From</label><input type="date" name="from" value="{{ $from->toDateString() }}" class="form-control"></div>
        <div class="col-md-3"><label class="form-label">To</label><input type="date" name="to" value="{{ $to->toDateString() }}" class="form-control"></div>
        <div class="col-auto"><button class="btn btn-gold">Generate</button></div>
        <div class="col-auto"><a class="btn btn-outline-gold" href="{{ route('admin.reports.index', ['from' => $from->toDateString(), 'to' => $to->toDateString(), 'export' => 'csv']) }}"><i class="bi bi-download"></i> Export CSV</a></div>
    </form>
</div>
<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card-a"><div class="muted small">Revenue (completed orders)</div><div class="fs-3">PKR {{ number_format($revenue) }}</div></div></div>
    <div class="col-md-4"><div class="card-a"><div class="muted small">Completed orders</div><div class="fs-3">{{ $count }}</div></div></div>
    <div class="col-md-4"><div class="card-a"><div class="muted small">Average order</div><div class="fs-3">PKR {{ number_format($average) }}</div></div></div>
</div>
<div class="row g-3">
    <div class="col-lg-7"><div class="card-a"><h5>Daily sales</h5>
        <div class="table-responsive"><table class="table table-a mb-0"><thead><tr><th>Date</th><th>Orders</th><th class="text-end">Revenue</th></tr></thead><tbody>
        @forelse($daily as $d => $row)<tr><td>{{ \Carbon\Carbon::parse($d)->format('d M Y') }}</td><td>{{ $row['orders'] }}</td><td class="text-end">PKR {{ number_format($row['revenue']) }}</td></tr>@empty<tr><td colspan="3" class="muted">No completed orders in this period.</td></tr>@endforelse
        </tbody></table></div></div></div>
    <div class="col-lg-5">
        <div class="card-a mb-3"><h5>Top foods</h5>@forelse($topFoods as $f)<div class="d-flex justify-content-between py-1"><span>{{ $f->food_name }}</span><span class="muted">{{ $f->qty }} sold &middot; PKR {{ number_format($f->revenue) }}</span></div>@empty<p class="muted mb-0">No data.</p>@endforelse</div>
        <div class="card-a"><h5>By payment method</h5>@forelse($byMethod as $m => $v)<div class="d-flex justify-content-between py-1"><span>{{ ucfirst(str_replace('_', ' ', $m)) }}</span><span>PKR {{ number_format($v) }}</span></div>@empty<p class="muted mb-0">No data.</p>@endforelse</div>
    </div>
</div>
@endsection
