@extends('layouts.admin')
@section('title', 'Customer Reviews')
@section('content')
<div class="card-a">
    <div class="table-responsive"><table class="table table-a align-middle"><thead><tr><th>Customer</th><th>Rating</th><th>Comment</th><th>Visible</th><th class="text-end">Actions</th></tr></thead><tbody>
    @forelse($reviews as $r)
        <tr><td>{{ $r->user->name }}</td><td class="text-warning">{{ str_repeat('★', $r->rating) }}</td><td style="max-width:360px">{{ $r->comment }}</td><td>{!! $r->is_approved ? '<span class="text-success">Approved</span>' : '<span class="muted">Hidden</span>' !!}</td>
        <td class="text-end"><form method="POST" action="{{ route('admin.reviews.toggle', $r) }}" class="d-inline">@csrf @method('PATCH')<button class="btn btn-outline-gold btn-sm">{{ $r->is_approved ? 'Hide' : 'Approve' }}</button></form>
        <form method="POST" action="{{ route('admin.reviews.destroy', $r) }}" class="d-inline" data-confirm="Delete this review?">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Delete</button></form></td></tr>
    @empty<tr><td colspan="5" class="muted">No reviews yet.</td></tr>@endforelse
    </tbody></table></div>
    {{ $reviews->links() }}
</div>
@endsection
