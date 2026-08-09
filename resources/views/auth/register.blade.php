@extends('layouts.auth')

@section('content')
    <h1>Create your account</h1>
    <p class="muted">Your budget starts with a secure account.</p>

    <form method="post" action="{{ route('register') }}">
        @csrf

        <label>
            Name
            <input name="name" value="{{ old('name') }}" required>
        </label>

        <label>
            Email
            <input name="email" type="email" value="{{ old('email') }}" required>
        </label>

        <label>
            How will you use Xpend?
            <select name="usage_mode">
                <option value="individual">Individual</option>
                <option value="partner">Partner</option>
                <option value="family">Family</option>
            </select>
        </label>

        <label>
            Password
            <input name="password" type="password" required>
        </label>

        <label>
            Confirm password
            <input name="password_confirmation" type="password" required>
        </label>

        <p class="hint">12+ characters with upper/lowercase letters, a number, and special character.</p>

        <button>Create account</button>
    </form>

    <p>Already registered? <a href="{{ route('login') }}">Sign in</a></p>
@endsection
