<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#20342d">
    <title>{{ $title ?? 'Xpend — Household finance' }}</title>
    <link rel="stylesheet" href="{{ asset('xpend.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to content</a>

    <div class="app-shell">
        <header class="sidebar">
            <a class="brand" href="{{ route('dashboard') }}" aria-label="Xpend dashboard">
                <span class="brand-title">Xpend</span>
                <small>Household finance</small>
            </a>

            <nav aria-label="Primary navigation">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span>Overview</span>
                </a>
                <a href="{{ route('expenses.index') }}" class="{{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                    <span>Expenses</span>
                </a>
                <a href="{{ route('household') }}" class="{{ request()->routeIs('household') ? 'active' : '' }}">
                    <span>Household</span>
                </a>
                <a href="{{ route('reports.create') }}" class="{{ request()->routeIs('reports.create') ? 'active' : '' }}">
                    <span>Support</span>
                </a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.*') ? 'active' : '' }}">
                        <span>Administration</span>
                    </a>
                @endif
            </nav>

            <div class="account">
                <a class="account-profile" href="{{ route('profile') }}">
                    <span class="user-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="account-copy">
                        <b>{{ auth()->user()->name }}</b>
                        <small>View profile</small>
                    </span>
                </a>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="link">Sign out</button>
                </form>
            </div>
        </header>

        <div class="app-content">
            <main id="main-content" class="container">
                @if(session('success'))
                    <div class="alert success" role="status">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert error" role="alert">
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert error" role="alert">
                        <span>Please correct the highlighted fields.</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    <script src="{{ asset('password-strength.js') }}" defer></script>
</body>
</html>
