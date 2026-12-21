@extends('layouts.app')
@section('title', 'Forgot Password')
@section('content')
<section class="auth-wrap">
    <div class="container" style="max-width:480px">
        <div class="panel" data-aos="fade-up">
            <h2 class="text-center mb-2">Reset password</h2>
            <p class="text-center text-muted-soft mb-4">Enter your email and we will send you a reset link.</p>
            <form method="POST" action="{{ route('password.email') }}" class="vstack gap-3">
                @csrf
                <div><label class="form-label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus></div>
                <button class="btn btn-gold w-100" type="submit">Send Reset Link</button>
            </form>
            <p class="text-center mt-4 mb-0"><a href="{{ route('login') }}">Back to login</a></p>
        </div>
    </div>
</section>
@endsection
