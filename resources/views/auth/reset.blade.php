@extends('layouts.auth')

@section('content')
    <h1>Choose a new password</h1>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <label>
            Email
            <input name="email" type="email" required>
        </label>

        <label>
            New password
            <input name="password" type="password" required>
        </label>

        <label>
            Confirm password
            <input name="password_confirmation" type="password" required>
        </label>

        <button>Reset password</button>
    </form>
@endsection
