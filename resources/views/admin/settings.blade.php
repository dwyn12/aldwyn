@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Administration</p>
            <h1>System Settings</h1>
        </div>
    </div>

    @include('admin._nav')

    <section class="panel">
        <p style="color: var(--text-muted, #64748b); text-align: center; padding: 32px 16px;">
            No system settings are currently configured.
        </p>
    </section>
@endsection
