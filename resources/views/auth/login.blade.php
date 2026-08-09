@extends('layouts.auth')

@section('content')
    <h1>Welcome back</h1>
    <p class="muted">Sign in to manage your spending.</p>

    <form method="post" action="{{ route('login') }}">
        @csrf

        <label>
            Email
            <input name="email" type="email" value="{{ old('email') }}" required autofocus>
        </label>

        <label>
            Password
            <input name="password" type="password" required>
        </label>

        <label class="check">
            <input type="checkbox" name="remember">
            Keep me signed in
        </label>

        <button>Sign in</button>
    </form>

    <p>
        <a href="{{ route('password.request') }}">Forgot password?</a>
        · New here? <a href="{{ route('register') }}">Create an account</a>
    </p>
@endsection
