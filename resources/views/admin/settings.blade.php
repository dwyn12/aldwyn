@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Administration</p>
            <h1>System settings</h1>
        </div>
        <a href="{{ route('admin.dashboard') }}">Back</a>
    </div>

    <section class="panel form-panel">
        <form method="post" action="{{ route('admin.settings.save') }}">
            @csrf
            @method('PUT')

            <label class="check">
                <input type="hidden" name="registration_enabled" value="0">
                <input type="checkbox" name="registration_enabled" value="1" @checked($registrationEnabled === '1')>
                Allow new account registrations
            </label>

            <label>
                Support email
                <input type="email" name="support_email" value="{{ $supportEmail }}" placeholder="support@example.com">
            </label>

            <button>Save settings</button>
        </form>
    </section>
@endsection
