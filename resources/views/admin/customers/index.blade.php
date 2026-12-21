@extends('layouts.admin')
@section('title', 'Customers')
@section('content')
<div class="card-a">
    <form method="GET" class="d-flex gap-2 mb-3" style="max-width:480px"><input name="q" value="{{ $q }}" class="form-control" placeholder="Search name, email, phone"><button class="btn btn-outline-gold">Search</button></form>
    <div class="table-responsive"><table class="table table-a table-hover align-middle"><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Orders</th><th>Spent</th><th>Joined</th><th class="text-end">Actions</th></tr></thead><tbody>
    @forelse($customers as $c)
        <tr><td>{{ $c->name }}</td><td>{{ $c->email }}</td><td>{{ $c->phone ?: '-' }}</td><td>{{ $c->orders_count }}</td><td>PKR {{ number_format($c->orders_sum_total ?? 0) }}</td><td>{{ $c->created_at->format('d M Y') }}</td>
        <td class="text-end"><a href="{{ route('admin.customers.show', $c) }}" class="btn btn-outline-gold btn-sm">View</a>
        <form method="POST" action="{{ route('admin.customers.destroy', $c) }}" class="d-inline" data-confirm="Delete this customer account? Their orders are kept.">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Delete</button></form></td></tr>
    @empty<tr><td colspan="7" class="muted">No customers found.</td></tr>@endforelse
    </tbody></table></div>
    {{ $customers->links() }}
</div>
@endsection
