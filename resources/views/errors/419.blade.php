@extends('layouts.app')
@section('title', 'Session expired')
@section('content')
<section class="section text-center" style="padding-top:11rem;min-height:80vh">
    <div class="container">
        <div class="stat-num" style="font-size:6rem">419</div>
        <h2 class="mt-2">Session expired</h2>
        <p class="text-muted-soft">Please go back, refresh the page and try again.</p>
        <a href="{{ route('home') }}" class="btn btn-gold">Back to Home</a>
    </div>
</section>
@endsection
