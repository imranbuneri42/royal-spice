@extends('layouts.app')
@section('title', 'Register')
@section('content')
<section class="auth-wrap">
    <div class="container" style="max-width:520px">
        <div class="panel" data-aos="fade-up">
            <h2 class="text-center mb-4">Create your account</h2>
            <form method="POST" action="{{ route('register.store') }}" class="vstack gap-3">
                @csrf
                <div><label class="form-label" for="name">Full name</label><input id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required></div>
                <div><label class="form-label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required></div>
                <div><label class="form-label" for="phone">Phone (optional)</label><input id="phone" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror"></div>
                <div><label class="form-label" for="password">Password (min 8 characters)</label><input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required></div>
                <div><label class="form-label" for="password_confirmation">Confirm password</label><input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required></div>
                <button class="btn btn-gold w-100" type="submit">Register</button>
            </form>
            <p class="text-center mt-4 mb-0 text-muted-soft">Already registered? <a href="{{ route('login') }}">Login</a></p>
        </div>
    </div>
</section>
@endsection
