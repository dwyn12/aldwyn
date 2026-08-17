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

                <label class="password-field">
                    New Password
                    <input
                        id="profile-password"
                        name="password"
                        type="password"
                        required
                        minlength="14"
                        maxlength="72"
                        pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9\s]).{14,72}"
                        autocomplete="new-password"
                        placeholder="At least 14 characters"
                        aria-describedby="profile-password-strength"
                    >
                </label>

                @include('components.password-strength', ['inputId' => 'profile-password'])

                <label>
                    Confirm New Password
                    <input name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Repeat your password">
                </label>

                <button type="submit" class="button secondary">Update password</button>
            </form>
        </article>
    </section>
@endsection
