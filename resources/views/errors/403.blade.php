@extends('layouts.app')
@section('title', 'Access denied')
@section('content')
<section class="section text-center" style="padding-top:11rem;min-height:80vh">
    <div class="container">
        <div class="stat-num" style="font-size:6rem">403</div>
        <h2 class="mt-2">Access denied</h2>
        <p class="text-muted-soft">You do not have permission to open this page.</p>
        <a href="{{ route('home') }}" class="btn btn-gold">Back to Home</a>
    </div>
</section>
@endsection
