@extends('layouts.app')
@section('title', 'Page not found')
@section('content')
<section class="section text-center" style="padding-top:11rem;min-height:80vh">
    <div class="container">
        <div class="stat-num" style="font-size:6rem">404</div>
        <h2 class="mt-2">Page not found</h2>
        <p class="text-muted-soft">The page you are looking for does not exist.</p>
        <a href="{{ route('home') }}" class="btn btn-gold">Back to Home</a>
    </div>
</section>
@endsection
