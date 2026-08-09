@extends('layouts.auth')

@section('content')
    <h1>Reset your password</h1>
    <p class="muted">We’ll email you a password-reset link.</p>

    <form method="post" action="{{ route('password.email') }}">
        @csrf
        <label>
            Email
            <input name="email" type="email" required autofocus>
        </label>
        <button>Email reset link</button>
    </form>

    <p><a href="{{ route('login') }}">Back to sign in</a></p>
@endsection
