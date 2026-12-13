<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'Dashboard - PAWPAL')</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;700&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="dash">
        <aside class="side">
            <b class="side-logo">🐾 PAWPAL</b>
            <div class="side-user">
                <b>{{ auth()->user()->name }}</b><br>
                {{ ucfirst(auth()->user()->role) }}
            </div>

            @yield('menu')

            <form class="side-logout" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </aside>

        <section class="dm">
            @if (session('success'))
                <div class="ok" style="margin-bottom:14px">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="err-box">{{ session('error') }}</div>
            @endif

            @yield('content')
        </section>
    </div>
</body>
</html>
