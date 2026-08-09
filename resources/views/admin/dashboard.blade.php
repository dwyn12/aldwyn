@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">System administration</p>
            <h1>Administrator dashboard</h1>
        </div>
        <div>
            <a href="{{ route('admin.users') }}">Users</a> ·
            <a href="{{ route('admin.groups') }}">Groups</a> ·
            <a href="{{ route('admin.reports') }}">Reports</a> ·
            <a href="{{ route('admin.settings') }}">Settings</a>
        </div>
    </div>

    <section class="stats">
        <article>
            <small>Registered users</small>
            <strong>{{ $users }}</strong>
        </article>
        <article>
            <small>Active users</small>
            <strong>{{ $active }}</strong>
        </article>
        <article>
            <small>Households</small>
            <strong>{{ $groups }}</strong>
        </article>
        <article>
            <small>Expenses recorded</small>
            <strong>{{ $expenses }}</strong>
        </article>
    </section>

    <section class="grid">
        <article class="panel">
            <h2>Recent registrations</h2>
            @forelse($recentUsers as $user)
                <div class="member">
                    <b>{{ $user->name }}</b>
                    <small>{{ $user->email }} · {{ $user->created_at->format('M j') }}</small>
                </div>
            @empty
                <p class="empty">No registered users.</p>
            @endforelse
        </article>

        <article class="panel">
            <h2>System activity</h2>
            @forelse($logs as $log)
                <div class="member">
                    <b>{{ $log->action }}</b>
                    <small>{{ $log->name ?? 'System' }} · {{ \Carbon\Carbon::parse($log->created_at)->diffForHumans() }}</small>
                </div>
            @empty
                <p class="empty">No activity yet.</p>
            @endforelse
        </article>
    </section>
@endsection
