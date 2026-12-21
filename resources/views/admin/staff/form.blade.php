@extends('layouts.admin')
@section('title', $member->exists ? 'Edit Staff Member' : 'Add Staff Member')
@section('content')
<div class="card-a" style="max-width:720px">
    <form method="POST" action="{{ $member->exists ? route('admin.staff.update', $member) : route('admin.staff.store') }}" class="row g-3">
        @csrf @if($member->exists) @method('PUT') @endif
        <div class="col-md-6"><label class="form-label" for="name">Name</label><input id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $member->name) }}" required></div>
        <div class="col-md-6"><label class="form-label" for="position">Position</label><input id="position" name="position" class="form-control @error('position') is-invalid @enderror" value="{{ old('position', $member->position) }}" required></div>
        <div class="col-md-4"><label class="form-label" for="phone">Phone</label><input id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $member->phone) }}"></div>
        <div class="col-md-4"><label class="form-label" for="salary">Salary (PKR)</label><input id="salary" type="number" min="0" name="salary" class="form-control" value="{{ old('salary', $member->salary ? (int) $member->salary : '') }}"></div>
        <div class="col-md-4"><label class="form-label" for="joined_at">Joined on</label><input id="joined_at" type="date" name="joined_at" class="form-control" value="{{ old('joined_at', $member->joined_at) }}"></div>
        <div class="col-12 form-check form-switch ms-3"><input class="form-check-input" type="checkbox" role="switch" name="is_active" id="is_active" value="1" @checked(old('is_active', $member->exists ? $member->is_active : true))><label class="form-check-label" for="is_active">Active</label></div>
        @unless($member->exists)
            <div class="col-12"><hr><small class="muted">Optional: create a staff login (can manage orders, reservations and payments).</small></div>
            <div class="col-md-6"><label class="form-label" for="login_email">Login email</label><input id="login_email" type="email" name="login_email" class="form-control @error('login_email') is-invalid @enderror" value="{{ old('login_email') }}"></div>
            <div class="col-md-6"><label class="form-label" for="login_password">Login password (min 8)</label><input id="login_password" type="password" name="login_password" class="form-control @error('login_password') is-invalid @enderror"></div>
        @endunless
        <div class="col-12"><button class="btn btn-gold">Save</button> <a href="{{ route('admin.staff.index') }}" class="btn btn-outline-gold">Cancel</a></div>
    </form>
</div>
@endsection
