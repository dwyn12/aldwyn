@extends('layouts.auth')

@section('content')
    <h1>Welcome back</h1>
    <p class="muted" style="text-align: center; margin-top: -8px;">Sign in to your Xpend account</p>

    <form method="post" action="{{ route('login') }}">
        @csrf

        <label>
            Email address
            <input name="email" type="email" value="{{ old('email') }}" required autofocus placeholder="you@example.com">
        </label>

        <label>
            Password
            <input name="password" type="password" required placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;">
        </label>

        <label class="check" style="margin-top: 12px;">
            <input type="checkbox" name="remember" value="1">
            <span>Keep me signed in</span>
        </label>

        <button type="submit" class="button">Sign in</button>
    </form>

    <div style="text-align: center; margin-top: 20px; font-size: 14px;" class="muted">
        <a href="{{ route('password.request') }}">Forgot password?</a>
        <div style="margin-top: 10px;">
            New here? <a href="{{ route('register') }}" style="font-weight: 700;">Create an account</a>
        </div>
    </div>
@endsection
