<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk · Inventaris IT</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="auth-body">
    <main class="auth-wrap">
        <div class="auth-card">
            <div class="auth-head">
                <b>Inventaris IT</b>
                <small>Satuan Kerja</small>
            </div>

            <h1>Masuk</h1>
            <p class="auth-sub">Halaman ini hanya untuk petugas yang berwenang.</p>

            @if (session('status'))
                <div class="flash">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" autocomplete="on" novalidate>
                @csrf

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" inputmode="email"
                           value="{{ old('email') }}" required autofocus autocomplete="username"
                           @error('email') aria-invalid="true" @enderror>
                </div>

                <div class="field">
                    <label for="password">Kata sandi</label>
                    <input id="password" name="password" type="password" required
                           autocomplete="current-password"
                           @error('password') aria-invalid="true" @enderror>
                </div>

                <label class="check">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <span>Ingat saya di perangkat ini</span>
                </label>

                <button type="submit" class="btn btn-block">Masuk</button>
            </form>

            <p class="auth-note">
                Akses dicatat. Percobaan masuk yang gagal berulang akan diblokir sementara.
            </p>
        </div>
    </main>
</body>
</html>
