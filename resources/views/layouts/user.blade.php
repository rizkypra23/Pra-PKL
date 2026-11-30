<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi UKS') — UKS PPLG</title>
    <script src="{{ asset('js/theme.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="app-shell user-app-shell{{ $appMediaUrl ? ' has-background-media' : '' }}">
    @if ($appMediaUrl)
        <div class="app-background" aria-hidden="true">
            @if ($appMediaType === 'video')
                <video src="{{ $appMediaUrl }}" autoplay muted loop playsinline></video>
            @else
                <img src="{{ $appMediaUrl }}" alt="">
            @endif
        </div>
    @endif

    <header class="user-header">
        <a href="{{ route('dashboard') }}" class="user-brand">
            <span class="user-brand-icon" aria-hidden="true">U</span>
            <span>
                <strong>UKS PPLG</strong>
                <small>Sistem Informasi UKS</small>
            </span>
        </a>

        <nav class="user-navigation" aria-label="Navigasi utama">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('kunjungan.index') }}" class="{{ request()->routeIs('kunjungan.*') ? 'active' : '' }}">Kunjungan</a>
            <a href="{{ route('siswa.index') }}" class="{{ request()->routeIs('siswa.*') ? 'active' : '' }}">Data Siswa</a>
            <a href="{{ route('obat.index') }}" class="{{ request()->routeIs('obat.*') ? 'active' : '' }}">Data Obat</a>
        </nav>

        <div class="user-header-account">
            <span>{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm">Keluar</button>
            </form>
        </div>
    </header>

    <main class="user-content">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <div>
                    <strong>Terjadi kesalahan input:</strong>
                    <ul style="margin: 4px 0 0 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>
</div>

@stack('scripts')
</body>
</html>
