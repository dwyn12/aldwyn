<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Xpend</title>
    <link rel="stylesheet" href="{{ asset('xpend.css') }}">
</head>
<body class="auth">
    <section class="auth-card">
        <a class="brand" href="/">
            X<span>pend</span>
            <small>Track together. Spend smarter.</small>
        </a>

        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert error">{{ $errors->first() }}</div>
        @endif

        @yield('content')
    </section>
</body>
</html>
