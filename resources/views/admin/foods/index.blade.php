@extends('layouts.admin')
@section('title', 'Foods / Menu')
@section('content')
<div class="card-a">
    <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
        <form method="GET" class="d-flex gap-2"><input name="q" value="{{ $q }}" class="form-control" placeholder="Search foods"><button class="btn btn-outline-gold">Search</button></form>
        <a href="{{ route('admin.foods.create') }}" class="btn btn-gold"><i class="bi bi-plus-lg"></i> Add New Food</a>
    </div>
    <div class="table-responsive"><table class="table table-a table-hover align-middle"><thead><tr><th></th><th>Name</th><th>Category</th><th>Price (PKR)</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody>
    @forelse($foods as $f)
        <tr><td><img class="thumb-sm" src="{{ $f->image_url }}" alt="" onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder.svg') }}'"></td>
        <td>{{ $f->name }} @if($f->is_popular)<i class="bi bi-star-fill text-warning" title="Popular"></i>@endif</td><td>{{ $f->category->name }}</td>
        <td>{{ number_format($f->price) }} @if($f->has_discount)<small class="text-success">→ {{ number_format($f->discount_price) }}</small>@endif</td>
        <td>{!! $f->is_available ? '<span class="text-success">Available</span>' : '<span class="text-danger">Unavailable</span>' !!}</td>
        <td class="text-end"><a href="{{ route('admin.foods.edit', $f) }}" class="btn btn-outline-gold btn-sm">Edit</a>
            <form method="POST" action="{{ route('admin.foods.destroy', $f) }}" class="d-inline" data-confirm="Delete {{ $f->name }}?">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Delete</button></form></td></tr>
    @empty<tr><td colspan="6" class="muted">No foods found.</td></tr>@endforelse
    </tbody></table></div>
    {{ $foods->links() }}
</div>
@endsection
