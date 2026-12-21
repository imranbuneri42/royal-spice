@extends('layouts.app')
@section('title', 'My Profile')
@section('content')
<x-page-hero title="My Profile" subtitle="Manage your details, review your visits." image="photo-1517248135467-4c7edcad34c4" />
<section class="section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="panel">
                    <h4 class="mb-3">Account details</h4>
                    <form method="POST" action="{{ route('profile.update') }}" class="row g-3">
                        @csrf @method('PUT')
                        <div class="col-md-6"><label class="form-label" for="name">Name</label><input id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required></div>
                        <div class="col-md-6"><label class="form-label" for="phone">Phone</label><input id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}"></div>
                        <div class="col-12"><label class="form-label">Email</label><input class="form-control" value="{{ $user->email }}" disabled></div>
                        <div class="col-12"><label class="form-label" for="address">Delivery address</label><textarea id="address" name="address" rows="2" class="form-control">{{ old('address', $user->address) }}</textarea></div>
                        <div class="col-12"><hr class="border-secondary"><small class="text-muted-soft">Change password (leave blank to keep the current one)</small></div>
                        <div class="col-md-4"><label class="form-label" for="current_password">Current password</label><input id="current_password" type="password" name="current_password" class="form-control"></div>
                        <div class="col-md-4"><label class="form-label" for="password">New password</label><input id="password" type="password" name="password" class="form-control"></div>
                        <div class="col-md-4"><label class="form-label" for="password_confirmation">Confirm</label><input id="password_confirmation" type="password" name="password_confirmation" class="form-control"></div>
                        <div class="col-12"><button class="btn btn-gold" type="submit">Save Changes</button></div>
                    </form>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="panel mb-4">
                    <h4>Orders</h4>
                    <p class="text-muted-soft">You have placed <strong class="text-gold">{{ $orderCount }}</strong> order(s).</p>
                    <a href="{{ route('customer.orders') }}" class="btn btn-outline-gold btn-sm">View Order History</a>
                </div>
                <div class="panel mb-4">
                    <h4>Recent reservations</h4>
                    @forelse($reservations as $r)
                        <div class="summary-line"><span>{{ $r->reservation_date->format('d M Y') }}, {{ \Carbon\Carbon::parse($r->reservation_time)->format('h:i A') }} ({{ $r->guests }} guests)</span><span class="text-gold">{{ ucfirst($r->status) }}</span></div>
                    @empty
                        <p class="text-muted-soft mb-0">No reservations yet.</p>
                    @endforelse
                </div>
                <div class="panel">
                    <h4>Leave a review</h4>
                    <form method="POST" action="{{ route('reviews.store') }}" class="vstack gap-3">
                        @csrf
                        <select name="rating" class="form-select" aria-label="Rating">@for($i = 5; $i >= 1; $i--)<option value="{{ $i }}">{{ $i }} star{{ $i > 1 ? 's' : '' }}</option>@endfor</select>
                        <textarea name="comment" rows="3" class="form-control" placeholder="Tell us about your visit" required></textarea>
                        <button class="btn btn-outline-gold" type="submit">Submit Review</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
