<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#20342d">
    <title>Xpend — Household finance</title>
    <link rel="stylesheet" href="{{ asset('xpend.css') }}">
</head>
<body class="auth">
    <main class="auth-shell">
        <aside class="auth-intro">
            <a class="brand" href="/">
                <span class="brand-title">Xpend</span>
                <small>Household finance</small>

                 <h2>Keep everyday spending in one place.</h2>
            </a>
           
          
        </aside>

        <section class="auth-card">
            @if(session('success'))
                <div class="alert success" role="status">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert error" role="alert">
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            @yield('content')
        </section>
    </main>
    <script src="{{ asset('password-strength.js') }}" defer></script>
</body>
</html>
