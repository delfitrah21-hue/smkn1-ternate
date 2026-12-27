<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Masuk Admin · SMKN 1 Ternate</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="{{ asset('css/site.css') }}?v=2" rel="stylesheet"><link href="{{ asset('css/admin.css') }}" rel="stylesheet"></head>
<body class="login-page"><main class="login-card">
    <a class="brand-lockup mb-4" href="{{ route('home') }}"><span class="brand-mark">S1</span><span><strong>SMKN 1 Ternate</strong><small>Area administrator</small></span></a>
    <span class="section-kicker">Selamat datang kembali</span><h1 class="h3 fw-bold mt-1">Masuk ke dashboard</h1><p class="text-secondary small">Gunakan akun administrator sekolah.</p>
    <form method="POST" action="{{ route('admin.login.store') }}" class="mt-4">@csrf
        <div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="mb-3"><label class="form-label" for="password">Kata sandi</label><input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" autocomplete="current-password" required>@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="form-check mb-4"><input class="form-check-input" id="remember" type="checkbox" name="remember" value="1"><label class="form-check-label small" for="remember">Ingat saya di perangkat ini</label></div>
        <button class="btn btn-brand btn-lg w-100" type="submit">Masuk <span>→</span></button>
    </form><a class="login-back" href="{{ route('home') }}">← Kembali ke website</a>
</main></body></html>
