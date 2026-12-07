<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Inventaris IT') · Inventaris Perangkat</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="{{ route('perangkat.index') }}">
                <b>Inventaris IT</b>
                <small>Satuan Kerja</small>
            </a>
            <div class="topbar-right">
                <nav class="nav">
                    <a href="{{ route('perangkat.index') }}" class="{{ request()->routeIs('perangkat.index', 'perangkat.show') ? 'active' : '' }}">Perangkat</a>
                </nav>
                <a class="btn" href="{{ route('perangkat.create') }}">+ Perangkat Baru</a>
                <div class="user-chip">
                    <span><b>{{ auth()->user()->name }}</b></span>
                    <form method="POST" action="{{ route('logout') }}" class="logout-form">
                        @csrf
                        <button type="submit">Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <main class="wrap">
        @if (session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="foot">
        Laravel {{ Illuminate\Foundation\Application::VERSION }} · PHP {{ PHP_VERSION }} · Basis data SQLite
    </footer>
</body>
</html>
