@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Administration</p>
            <h1>Admin Control Panel</h1>
        </div>
    </div>

    @include('admin._nav')

    <section class="stats">
        <article>
            <small>Total Users</small>
            <strong>{{ number_format($users) }}</strong>
            <span>Registered accounts</span>
        </article>

        <article>
            <small>Active Accounts</small>
            <strong>{{ number_format($active) }}</strong>
            <span>Active status</span>
        </article>

        <article>
            <small>Households</small>
            <strong>{{ number_format($groups) }}</strong>
            <span>Shared groups</span>
        </article>

        <article>
            <small>Total Expenses</small>
            <strong>{{ number_format($expenses) }}</strong>
            <span>Logged transactions</span>
        </article>
    </section>

    <section class="grid">
        <article class="panel">
            <div class="panel-head">
                <h2>Recent Registered Users</h2>
            </div>
            @forelse($recentUsers as $user)
                <div class="member">
                    <span>{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    <b>{{ $user->name }}</b>
                    <small>{{ $user->email }} &middot; {{ $user->created_at->format('M j, Y') }}</small>
                </div>
            @empty
                <p class="empty">No users registered yet.</p>
            @endforelse
        </article>

        <article class="panel">
            <div class="panel-head">
                <h2>Activity Log</h2>
            </div>
            @forelse($logs as $log)
                <div class="member" style="padding: 10px 0;">
                    <b>{{ $log->action ?? 'Action' }}</b>
                    <small>{{ $log->name ?? 'System' }} &middot; {{ \Carbon\Carbon::parse($log->created_at)->diffForHumans() }}</small>
                </div>
            @empty
                <p class="empty">No recent activity.</p>
            @endforelse
        </article>
    </section>
@endsection
