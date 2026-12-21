@extends('layouts.app')
@section('title', 'Login')
@section('content')
<section class="auth-wrap">
    <div class="container" style="max-width:480px">
        <div class="panel" data-aos="fade-up">
            <h2 class="text-center mb-1">Welcome back</h2>
            <p class="text-center text-muted-soft mb-4">Log in to track orders and manage reservations.</p>
            <form method="POST" action="{{ route('login.attempt') }}" class="vstack gap-3">
                @csrf
                <div><label class="form-label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus></div>
                <div><label class="form-label" for="password">Password</label><input id="password" type="password" name="password" class="form-control" required></div>
                <div class="d-flex justify-content-between align-items-center">
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label text-muted-soft" for="remember">Remember me</label></div>
                    <a href="{{ route('password.request') }}" class="small">Forgot password?</a>
                </div>
                <button class="btn btn-gold w-100" type="submit">Login</button>
            </form>
            <p class="text-center mt-4 mb-0 text-muted-soft">New here? <a href="{{ route('register') }}">Create an account</a></p>
        </div>
    </div>
</section>
@endsection
