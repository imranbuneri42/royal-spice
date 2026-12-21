@extends('layouts.app')
@section('title', 'Choose a New Password')
@section('content')
<section class="auth-wrap">
    <div class="container" style="max-width:480px">
        <div class="panel" data-aos="fade-up">
            <h2 class="text-center mb-4">Choose a new password</h2>
            <form method="POST" action="{{ route('password.update') }}" class="vstack gap-3">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div><label class="form-label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $email) }}" class="form-control" required></div>
                <div><label class="form-label" for="password">New password</label><input id="password" type="password" name="password" class="form-control" required></div>
                <div><label class="form-label" for="password_confirmation">Confirm new password</label><input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required></div>
                <button class="btn btn-gold w-100" type="submit">Reset Password</button>
            </form>
        </div>
    </div>
</section>
@endsection
