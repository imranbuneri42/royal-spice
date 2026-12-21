@extends('layouts.admin')
@section('title', 'Staff')
@section('content')
<div class="card-a">
    <div class="d-flex justify-content-between mb-3"><span class="muted">{{ $staff->count() }} staff members</span><a href="{{ route('admin.staff.create') }}" class="btn btn-gold btn-sm"><i class="bi bi-plus-lg"></i> Add Staff</a></div>
    <div class="table-responsive"><table class="table table-a table-hover align-middle"><thead><tr><th>Name</th><th>Position</th><th>Phone</th><th>Salary (PKR)</th><th>Login</th><th>Active</th><th class="text-end">Actions</th></tr></thead><tbody>
    @forelse($staff as $s)
        <tr><td>{{ $s->name }}</td><td>{{ $s->position }}</td><td>{{ $s->phone ?: '-' }}</td><td>{{ $s->salary ? number_format($s->salary) : '-' }}</td><td class="muted">{{ $s->user->email ?? 'No login' }}</td><td>{!! $s->is_active ? '<span class="text-success">Yes</span>' : '<span class="muted">No</span>' !!}</td>
        <td class="text-end"><a href="{{ route('admin.staff.edit', $s) }}" class="btn btn-outline-gold btn-sm">Edit</a>
        <form method="POST" action="{{ route('admin.staff.destroy', $s) }}" class="d-inline" data-confirm="Delete {{ $s->name }}?">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Delete</button></form></td></tr>
    @empty<tr><td colspan="7" class="muted">No staff yet.</td></tr>@endforelse
    </tbody></table></div>
</div>
@endsection
