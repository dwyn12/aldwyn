@extends('layouts.auth')

@section('content')
    <h1>Reset Password</h1>
    <p class="muted" style="text-align: center; margin-top: -8px;">We will email you a password-reset link.</p>

    <form method="post" action="{{ route('password.email') }}">
        @csrf

        <label>
            Email address
            <input name="email" type="email" value="{{ old('email') }}" required autofocus placeholder="you@example.com">
        </label>

        <button type="submit" class="button">Send reset link</button>
    </form>

    <div style="text-align: center; margin-top: 20px; font-size: 14px;" class="muted">
        Remembered your password? <a href="{{ route('login') }}" style="font-weight: 700;">Sign in</a>
    </div>
@endsection
