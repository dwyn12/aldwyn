@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Administration</p>
            <h1>Admin Control Panel</h1>
        </div>
    </div>

    <div class="admin-subnav">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
            <span>Overview</span>
        </a>
        <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            <span>Users</span>
        </a>
        <a href="{{ route('admin.groups') }}" class="{{ request()->routeIs('admin.groups') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            <span>Households</span>
        </a>
        <a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            <span>Reports</span>
        </a>
    </div>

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
