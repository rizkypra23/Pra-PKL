<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistem Informasi UKS</title>
    <script src="{{ asset('js/theme.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="auth-wrapper">
    <button type="button" class="btn btn-secondary btn-sm auth-theme-toggle" data-theme-toggle>
        <span data-theme-label>Mode gelap</span>
    </button>
    <div class="auth-card">
        <div style="text-align:center; margin-bottom:24px;">
            <div class="brand-icon" style="margin:0 auto 14px; width:52px; height:52px; font-size:24px;">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/><circle cx="12" cy="12" r="3"/></svg>
            </div>
            <h1 style="font-size:22px; font-weight:900; letter-spacing:-0.03em; color:var(--slate-900);">Sistem Informasi UKS</h1>
            <p style="font-size:13px; color:var(--slate-400); margin-top:4px;">Unit Kesehatan Sekolah &bull; PPLG</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="admin@uks.sch.id" required autofocus>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <div class="form-group" style="display:flex; align-items:center; gap:8px;">
                <input type="checkbox" id="remember" name="remember" value="1" style="accent-color:var(--primary-600);">
                <label for="remember" style="font-size:13px; color:var(--slate-500); cursor:pointer;">Ingat saya</label>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%; padding:12px; font-size:14px; border-radius:var(--radius);">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                Masuk ke Sistem
            </button>
        </form>

        <div class="demo-box">
            <strong style="color:var(--slate-700);">🔑 Akun Demo:</strong><br>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:6px; margin-top:6px;">
                <div>
                    <span class="badge badge-danger" style="font-size:10px;">Admin</span><br>
                    <code style="font-size:11px;">admin@uks.sch.id</code>
                </div>
                <div>
                    <span class="badge badge-info" style="font-size:10px;">Petugas</span><br>
                    <code style="font-size:11px;">user@uks.sch.id</code>
                </div>
            </div>
            <div style="margin-top:6px; font-size:11px;">Password: <code>password</code></div>
        </div>
    </div>
</div>
</body>
</html>
