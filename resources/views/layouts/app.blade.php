<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PAWPAL</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;700&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="topbar">
        <div class="in">
            <span class="logo">🐾 PAWPAL</span>
            <span>
                <a href="{{ route('admin.dashboard') }}" style="font-weight:600;margin-right:14px">Dashboard</a>
                <a href="{{ route('admin.categories.index') }}" style="font-weight:600">Kategori</a>
            </span>
        </div>
    </header>

    <main class="page">
        @if (session('success'))
            <div class="ok">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>