@extends('layouts.app')
@section('title', 'Something went wrong')
@section('content')
<section class="section text-center" style="padding-top:11rem;min-height:80vh">
    <div class="container">
        <div class="stat-num" style="font-size:6rem">500</div>
        <h2 class="mt-2">Something went wrong</h2>
        <p class="text-muted-soft">An unexpected error occurred. Please try again shortly.</p>
        <a href="{{ route('home') }}" class="btn btn-gold">Back to Home</a>
    </div>
</section>
@endsection
