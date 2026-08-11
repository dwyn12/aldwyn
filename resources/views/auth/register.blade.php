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

        <label>
            Password
            <input name="password" type="password" placeholder="Atleast 14 characters" > 
                   
        </label>

        <label>
            Confirm Password
            <input name="password_confirmation" type="password" required placeholder="Repeat your password">
        </label>

        <label>
            How do you plan to use Xpend?
            <select name="usage_mode" required>
                <option value="individual">Personal</option>
                <option value="partner">Shared household(Family/Partner) </option>
            </select>
        </label>

        <button type="submit" class="button">Create account</button>
    </form>

    <div style="text-align: center; margin-top: 20px; font-size: 14px;" class="muted">
        Already have an account? <a href="{{ route('login') }}" style="font-weight: 700;">Sign in</a>
    </div>
@endsection
