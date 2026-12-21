@extends('layouts.app')
@section('title', 'Contact')
@section('content')
<x-page-hero title="Contact Us" subtitle="Questions, feedback or a private event? Send us a message." image="photo-1517248135467-4c7edcad34c4" />
<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="panel">
                    <h3 class="mb-4">Send a message</h3>
                    <form method="POST" action="{{ route('contact.store') }}" class="row g-3">
                        @csrf
                        <div class="col-md-6"><label class="form-label" for="name">Name</label><input id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', auth()->user()->name ?? '') }}" required></div>
                        <div class="col-md-6"><label class="form-label" for="email">Email</label><input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', auth()->user()->email ?? '') }}" required></div>
                        <div class="col-md-6"><label class="form-label" for="phone">Phone (optional)</label><input id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}"></div>
                        <div class="col-md-6"><label class="form-label" for="subject">Subject</label><input id="subject" name="subject" class="form-control @error('subject') is-invalid @enderror" value="{{ old('subject') }}" required></div>
                        <div class="col-12"><label class="form-label" for="message">Message</label><textarea id="message" name="message" rows="5" class="form-control @error('message') is-invalid @enderror" required>{{ old('message') }}</textarea></div>
                        <div class="col-12"><button class="btn btn-gold" type="submit">Send Message</button></div>
                    </form>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="panel mb-4">
                    <p><i class="bi bi-geo-alt text-gold me-2"></i>{{ $site['address'] }}</p>
                    <p><i class="bi bi-telephone text-gold me-2"></i>{{ $site['phone'] }}</p>
                    <p><i class="bi bi-envelope text-gold me-2"></i>{{ $site['email'] }}</p>
                    <p><i class="bi bi-clock text-gold me-2"></i>{{ $site['opening_hours'] }}</p>
                    <div class="social">
                        @if($site['facebook'])<a href="{{ $site['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>@endif
                        @if($site['instagram'])<a href="{{ $site['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>@endif
                        @if($site['twitter'])<a href="{{ $site['twitter'] }}" target="_blank" rel="noopener" aria-label="X"><i class="bi bi-twitter-x"></i></a>@endif
                    </div>
                </div>
                @if($site['map_embed_url'])
                    <div style="height:320px"><iframe class="map-frame" src="{{ $site['map_embed_url'] }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Restaurant location on Google Maps"></iframe></div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
