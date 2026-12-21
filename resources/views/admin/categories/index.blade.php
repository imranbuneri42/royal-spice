@extends('layouts.admin')
@section('title', 'Food Categories')
@section('content')
<div class="card-a">
    <div class="d-flex justify-content-between mb-3"><span class="muted">{{ $categories->count() }} categories</span><a href="{{ route('admin.categories.create') }}" class="btn btn-gold btn-sm"><i class="bi bi-plus-lg"></i> Add Category</a></div>
    <div class="table-responsive"><table class="table table-a table-hover align-middle"><thead><tr><th>Name</th><th>Slug</th><th>Foods</th><th>Active</th><th class="text-end">Actions</th></tr></thead><tbody>
    @forelse($categories as $c)
        <tr><td>{{ $c->name }}</td><td class="muted">{{ $c->slug }}</td><td>{{ $c->foods_count }}</td><td>{!! $c->is_active ? '<span class="text-success">Yes</span>' : '<span class="muted">No</span>' !!}</td>
        <td class="text-end"><a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-outline-gold btn-sm">Edit</a>
            <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" class="d-inline" data-confirm="Delete this category?">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Delete</button></form></td></tr>
    @empty<tr><td colspan="5" class="muted">No categories yet.</td></tr>@endforelse
    </tbody></table></div>
</div>
@endsection
