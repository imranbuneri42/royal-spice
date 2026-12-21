@extends('layouts.admin')
@section('title', 'Table Management')
@section('content')
<div class="card-a">
    <div class="d-flex justify-content-between mb-3"><span class="muted">{{ $tables->count() }} tables</span><a href="{{ route('admin.tables.create') }}" class="btn btn-gold btn-sm"><i class="bi bi-plus-lg"></i> Add Table</a></div>
    <div class="table-responsive"><table class="table table-a table-hover align-middle"><thead><tr><th>Table No.</th><th>Capacity</th><th>Status</th><th>Upcoming reservations</th><th class="text-end">Actions</th></tr></thead><tbody>
    @forelse($tables as $t)
        <tr><td>{{ $t->table_number }}</td><td>{{ $t->capacity }} seats</td><td>{!! $t->status === 'available' ? '<span class="text-success">Available</span>' : '<span class="text-warning">Occupied</span>' !!}</td><td>{{ $t->upcoming_count }}</td>
        <td class="text-end"><a href="{{ route('admin.tables.edit', $t) }}" class="btn btn-outline-gold btn-sm">Edit</a>
        <form method="POST" action="{{ route('admin.tables.destroy', $t) }}" class="d-inline" data-confirm="Delete table {{ $t->table_number }}?">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Delete</button></form></td></tr>
    @empty<tr><td colspan="5" class="muted">No tables yet.</td></tr>@endforelse
    </tbody></table></div>
</div>
@endsection
