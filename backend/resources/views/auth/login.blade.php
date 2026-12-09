<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - {{ config('app.name', 'SIPANDA') }}</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/sipanda.css') }}" rel="stylesheet">
</head>
<body class="auth-body">
    <div class="auth-card">
        <div class="auth-brand">
            <span class="brand-mark">S</span>
            <h1>SIPANDA</h1>
            <p>Sistem Informasi Permintaan dan Pengembangan Aplikasi Daerah</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="form">
            @csrf

            <div class="field">
                <label for="login">Username atau Email</label>
                <input type="text" id="login" name="login" value="{{ old('login') }}" autofocus autocomplete="username" required>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="password-wrap">
                    <input type="password" id="password" name="password" autocomplete="current-password" required>
                    <button type="button" class="password-toggle" data-toggle-password="password">Lihat</button>
                </div>
            </div>

            <label class="checkbox">
                <input type="checkbox" name="remember" value="1">
                Ingat saya
            </label>

            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        </form>
    </div>

    <script src="{{ asset('js/sipanda.js') }}" defer></script>
</body>
</html>
