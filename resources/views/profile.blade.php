@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Account</p>
            <h1>Your profile</h1>
        </div>
    </div>

    <section class="grid">
        <article class="panel form-panel">
            <h2>Profile details</h2>
            <form method="post" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <label>
                    Name
                    <input name="name" value="{{ auth()->user()->name }}" required>
                </label>

                <label>
                    Email
                    <input name="email" type="email" value="{{ auth()->user()->email }}" required>
                </label>

                <button>Save profile</button>
            </form>
        </article>

        <article class="panel form-panel">
            <h2>Change password</h2>
            <form method="post" action="{{ route('profile.password') }}">
                @csrf
                @method('PUT')

                <label>
                    Current password
                    <input name="current_password" type="password" required>
                </label>

                <label>
                    New password
                    <input name="password" type="password" required>
                </label>

                <label>
                    Confirm new password
                    <input name="password_confirmation" type="password" required>
                </label>

                <button>Update password</button>
            </form>
        </article>
    </section>
@endsection
