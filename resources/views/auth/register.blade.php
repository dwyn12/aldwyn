@extends('layouts.auth')

@section('content')
    <h1>Create an account</h1>
    
    <form method="post" action="{{ route('register') }}">
        @csrf

        <label>
            Full Name
            <input name="name" value="{{ old('name') }}" required autofocus placeholder="Your name">
        </label>

        <label>
            Email address
            <input name="email" type="email" value="{{ old('email') }}" required placeholder="username@gmail.com">
        </label>

        <label class="password-field">
            Password
            <input
                id="register-password"
                name="password"
                type="password"
                required
                minlength="14"
                maxlength="72"
                pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9\s]).{14,72}"
                autocomplete="new-password"
                placeholder="At least 14 characters"
                aria-describedby="register-password-strength"
            >
        </label>

        @include('components.password-strength', ['inputId' => 'register-password'])

        <label>
            Confirm Password
            <input name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Repeat your password">
        </label>

        <label>
            How do you plan to use Xpend?
            <select name="usage_mode" required>
                <option value="individual">Personal</option>
                <option value="partner">Shared household (family or partner)</option>
            </select>
        </label>

        <button type="submit" class="button">Create account</button>
    </form>

    <div style="text-align: center; margin-top: 20px; font-size: 14px;" class="muted">
        Already have an account? <a href="{{ route('login') }}" style="font-weight: 700;">Sign in</a>
    </div>
@endsection
