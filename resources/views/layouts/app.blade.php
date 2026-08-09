<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Xpend' }}</title>
    <link rel="stylesheet" href="{{ asset('xpend.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <header>
        <a class="brand" href="{{ route('dashboard') }}">
            X<span>pend</span>
            <small>Track together. Spend smarter.</small>
        </a>

        <nav>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('expenses.index') }}">Expenses</a>
            <a href="{{ route('budget') }}">Budget</a>
            <a href="{{ route('household') }}">Household</a>
            <a href="{{ route('reports.create') }}">Support</a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}">Admin</a>
            @endif
        </nav>

        <div class="account">
            <a href="{{ route('profile') }}">{{ auth()->user()->name }}</a>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button class="link">Sign out</button>
            </form>
        </div>
    </header>

    <main class="container">
        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert error">Please correct the highlighted fields.</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
