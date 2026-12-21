@extends('layouts.app')
@section('title', 'Reserve a Table')
@section('content')
<x-page-hero title="Reserve a Table" subtitle="Choose a date and time. We assign the best available table for your party." image="photo-1555396273-367ea4eb4db5" />
<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="panel" data-aos="fade-up">
                    <form method="POST" action="{{ route('reservation.store') }}" class="row g-3 form-anim">
                        @csrf
                        @php $d = 0; @endphp
                        <div class="col-md-6 anim-field" style="animation-delay:{{ $d += .05 }}s"><label class="form-label" for="name">Full name</label><input id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name ?? '') }}" required></div>
                        <div class="col-md-6 anim-field" style="animation-delay:{{ $d += .05 }}s"><label class="form-label" for="phone">Phone number</label><input id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone ?? '') }}" required></div>
                        <div class="col-md-6 anim-field" style="animation-delay:{{ $d += .05 }}s"><label class="form-label" for="email">Email</label><input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email ?? '') }}" required></div>
                        <div class="col-md-6 anim-field" style="animation-delay:{{ $d += .05 }}s"><label class="form-label" for="guests">Number of guests</label><input id="guests" type="number" min="1" max="{{ $maxGuests }}" name="guests" class="form-control @error('guests') is-invalid @enderror" value="{{ old('guests', 2) }}" required></div>
                        <div class="col-md-6 anim-field" style="animation-delay:{{ $d += .05 }}s"><label class="form-label" for="reservation_date">Date</label><input id="reservation_date" type="date" min="{{ date('Y-m-d') }}" name="reservation_date" class="form-control @error('reservation_date') is-invalid @enderror" value="{{ old('reservation_date') }}" required></div>
                        <div class="col-md-6 anim-field" style="animation-delay:{{ $d += .05 }}s"><label class="form-label" for="reservation_time">Time</label>
                            <select id="reservation_time" name="reservation_time" class="form-select @error('reservation_time') is-invalid @enderror" required>
                                <option value="">Select a time</option>
                                @foreach($slots as $slot)<option value="{{ $slot }}" @selected(old('reservation_time') === $slot)>{{ \Carbon\Carbon::createFromFormat('H:i', $slot)->format('h:i A') }}</option>@endforeach
                            </select></div>
                        <div class="col-12 anim-field" style="animation-delay:{{ $d += .05 }}s"><label class="form-label" for="special_requests">Special requests (optional)</label><textarea id="special_requests" name="special_requests" rows="3" class="form-control">{{ old('special_requests') }}</textarea></div>
                        <div class="col-12 anim-field" style="animation-delay:{{ $d += .05 }}s"><button class="btn btn-gold btn-lg w-100" type="submit">Confirm Reservation</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
