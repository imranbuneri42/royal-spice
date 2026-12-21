@extends('layouts.admin')
@section('title', 'Contact Messages')
@section('content')
<div class="card-a">
    @forelse($messages as $m)
        <div class="border-bottom py-3" style="border-color:var(--line)!important">
            <div class="d-flex justify-content-between flex-wrap gap-2"><div><strong>{{ $m->subject }}</strong><br><small class="muted">{{ $m->name }} &middot; <a href="mailto:{{ $m->email }}">{{ $m->email }}</a> @if($m->phone)&middot; {{ $m->phone }}@endif &middot; {{ $m->created_at->format('d M Y, h:i A') }}</small></div>
                @if(auth()->user()->isAdmin())<form method="POST" action="{{ route('admin.messages.destroy', $m) }}" data-confirm="Delete this message?">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form>@endif</div>
            <p class="mb-0 mt-2">{{ $m->message }}</p>
        </div>
    @empty<p class="muted mb-0">No messages yet.</p>@endforelse
    <div class="mt-3">{{ $messages->links() }}</div>
</div>
@endsection
