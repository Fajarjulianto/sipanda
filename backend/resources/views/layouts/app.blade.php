<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIPANDA') - {{ config('app.name', 'SIPANDA') }}</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/sipanda.css') }}" rel="stylesheet">
</head>
<body>
    <div class="layout">
        <input type="checkbox" id="sidebar-toggle" class="sidebar-toggle" hidden>

        <aside class="sidebar">
            <div class="sidebar-brand">
                <span class="brand-mark">S</span>
                <div>
                    <strong>SIPANDA</strong>
                    <small>Sistem Permintaan Aplikasi Daerah</small>
                </div>
            </div>

            <nav class="sidebar-nav">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('permintaan.index') }}" class="nav-link {{ request()->routeIs('permintaan.*') ? 'active' : '' }}">Permintaan</a>
                @if (auth()->user()->peran === \App\Enums\PeranUser::Operator)
                    <a href="{{ route('permintaan.create') }}" class="nav-link {{ request()->routeIs('permintaan.create') ? 'active' : '' }}">Buat Permintaan</a>
                @endif
            </nav>

            <div class="sidebar-user">
                <div class="user-name">{{ auth()->user()->nama }}</div>
                <div class="user-role">{{ auth()->user()->peran->label() }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-block">Keluar</button>
                </form>
            </div>
        </aside>

        <div class="main">
            <header class="topbar">
                <label for="sidebar-toggle" class="btn btn-outline sidebar-btn">Menu</label>
                <h1 class="page-title">@yield('title', 'Dashboard')</h1>
                <div class="topbar-user">{{ auth()->user()->nama }} &middot; {{ auth()->user()->peran->label() }}</div>
            </header>

            <main class="content">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('js/sipanda.js') }}" defer></script>
</body>
</html>
