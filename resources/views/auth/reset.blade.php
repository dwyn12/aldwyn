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

        <label class="password-field">
            New Password
            <input
                id="reset-password"
                name="password"
                type="password"
                required
                minlength="14"
                maxlength="72"
                pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9\s]).{14,72}"
                autocomplete="new-password"
                placeholder="At least 14 characters"
                aria-describedby="reset-password-strength"
            >
        </label>

        @include('components.password-strength', ['inputId' => 'reset-password'])

        <label>
            Confirm New Password
            <input name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Confirm new password">
        </label>

        <button type="submit" class="button">Reset password</button>
    </form>
@endsection
