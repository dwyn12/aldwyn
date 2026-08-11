@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Account Settings</p>
            <h1>Your Profile</h1>
        </div>
    </div>

    <section class="grid">
        <article class="panel form-panel">
            <h2>Profile Details</h2>
            <form method="post" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <label>
                    Full Name
                    <input name="name" value="{{ auth()->user()->name }}" required>
                </label>

                <label>
                    Email Address
                    <input name="email" type="email" value="{{ auth()->user()->email }}" required>
                </label>

                <button type="submit" class="button">Save profile</button>
            </form>
        </article>

        <article class="panel form-panel">
            <h2>Security & Password</h2>
            <form method="post" action="{{ route('profile.password') }}">
                @csrf
                @method('PUT')

                <label>
                    Current Password
                    <input name="current_password" type="password" required placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;">
                </label>

                <label>
                    New Password
                    <input name="password" type="password" required placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;">
                </label>

                <label>
                    Confirm New Password
                    <input name="password_confirmation" type="password" required placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;">
                </label>

                <button type="submit" class="button secondary">Update password</button>
            </form>
        </article>
    </section>
@endsection
