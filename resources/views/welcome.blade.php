<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Sistem Informasi UKS') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card" style="text-align:center;">
        <h1 style="font-size:22px; font-weight:900; color:var(--slate-900); margin-bottom:8px;">Sistem Informasi UKS</h1>
        <p style="font-size:13px; color:var(--slate-500); margin-bottom:20px;">Unit Kesehatan Sekolah &bull; PPLG</p>
        @auth
            <a href="{{ route('dashboard') }}" class="btn btn-primary">Buka Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary">Masuk ke Sistem</a>
        @endauth
    </div>
</div>
</body>
</html>
