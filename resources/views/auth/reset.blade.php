@extends('layouts.auth')

@section('content')
    <h1>Set New Password</h1>
    <p class="muted" style="text-align: center; margin-top: -8px;">Enter your email and new password below.</p>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <label>
            Email address
            <input name="email" type="email" value="{{ old('email', $email ?? '') }}" required autofocus placeholder="you@example.com">
        </label>

        <label>
            New Password
            <input name="password" type="password" required placeholder="New password">
        </label>

        <label>
            Confirm New Password
            <input name="password_confirmation" type="password" required placeholder="Confirm new password">
        </label>

        <button type="submit" class="button">Reset password</button>
    </form>
@endsection
