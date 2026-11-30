@extends(auth()->user()->isAdmin() ? 'layouts.app' : 'layouts.user')

@section('title', 'Dashboard')
@section('header', 'Dashboard')
@section('breadcrumb', 'UKS PPLG / Dashboard Statistik')

@section('content')
@if (! auth()->user()->isAdmin())
    <section class="user-welcome">
        <p class="user-eyebrow">Beranda UKS</p>
        <h1>Halo, {{ auth()->user()->name }}!</h1>
        <p>Selamat datang. Catat kunjungan siswa atau lihat informasi UKS dari menu berikut.</p>
        <a href="{{ route('kunjungan.create') }}" class="btn btn-primary">Catat Kunjungan</a>
    </section>

    <section class="user-summary-grid" aria-label="Ringkasan UKS">
        <article class="user-summary-card">
            <span>Kunjungan hari ini</span>
            <strong>{{ $kunjunganHariIni }}</strong>
        </article>
        <article class="user-summary-card">
            <span>Total siswa terdaftar</span>
            <strong>{{ $totalSiswa }}</strong>
        </article>
        <article class="user-summary-card">
            <span>Jenis obat tersedia</span>
            <strong>{{ $totalJenisObat }}</strong>
        </article>
    </section>

    <section class="user-shortcuts">
        <a href="{{ route('kunjungan.index') }}" class="card">
            <strong>Riwayat Kunjungan</strong>
            <span>Lihat dan kelola catatan kunjungan UKS.</span>
        </a>
        <a href="{{ route('siswa.index') }}" class="card">
            <strong>Data Siswa</strong>
            <span>Cari informasi siswa yang terdaftar.</span>
        </a>
        <a href="{{ route('obat.index') }}" class="card">
            <strong>Data Obat</strong>
            <span>Lihat stok obat dan perlengkapan P3K.</span>
        </a>
    </section>
@else
{{-- ═══════════════════ STAT CARDS ═══════════════════ --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon red">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-label">Total Siswa</div>
            <div class="stat-value">{{ $totalSiswa }}</div>
            <div class="stat-note">{{ $totalSiswaLK }} laki-laki · {{ $totalSiswaPR }} perempuan</div>
        </div>
    </div>

    <div class="stat-card info">
        <div class="stat-icon blue">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-label">Jenis Obat & P3K</div>
            <div class="stat-value">{{ $totalJenisObat }}</div>
            <div class="stat-note">Total stok: {{ number_format($totalStokObat) }} unit</div>
        </div>
    </div>

    <div class="stat-card success">
        <div class="stat-icon green">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-label">Total Kunjungan</div>
            <div class="stat-value">{{ $totalKunjungan }}</div>
            <div class="stat-note">
                Hari ini: <span class="fw-bold">{{ $kunjunganHariIni }}</span> · Minggu ini: <span class="fw-bold">{{ $kunjunganMingguIni }}</span>
            </div>
        </div>
    </div>

    <div class="stat-card {{ ($obatMenipis->count() + $obatKadaluarsa->count()) > 0 ? 'warning' : 'success' }}">
        <div class="stat-icon {{ ($obatMenipis->count() + $obatKadaluarsa->count()) > 0 ? 'orange' : 'green' }}">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-label">Perlu Perhatian</div>
            <div class="stat-value">{{ $obatMenipis->count() + $obatKadaluarsa->count() }}</div>
            <div class="stat-note">{{ $obatMenipis->count() }} stok menipis · {{ $obatKadaluarsa->count() }} mendekati ED</div>
        </div>
    </div>
</div>

{{-- ═══════════════════ CHARTS ROW 1 ═══════════════════ --}}
<div class="two-col" style="margin-bottom:24px;">
    {{-- Line/Bar: Kunjungan 7 hari terakhir --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>
                Tren Kunjungan (7 Hari Terakhir)
            </div>
            <span class="badge badge-info">Harian</span>
        </div>
        <div class="card-body">
            <div class="chart-container">
                <canvas id="chartKunjunganHarian"></canvas>
            </div>
        </div>
    </div>

    {{-- Bar: Kunjungan per bulan --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="12" width="4" height="9" rx="1"/><rect x="10" y="7" width="4" height="14" rx="1"/><rect x="17" y="3" width="4" height="18" rx="1"/></svg>
                Kunjungan per Bulan (6 Bulan)
            </div>
            <span class="badge badge-primary">Bulanan</span>
        </div>
        <div class="card-body">
            <div class="chart-container">
                <canvas id="chartKunjunganBulanan"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════ CHARTS ROW 2 ═══════════════════ --}}
<div class="three-col" style="margin-bottom:24px;">
    {{-- Doughnut: Obat Terlaris --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"/><path d="M22 12A10 10 0 0 0 12 2v10z"/></svg>
                Obat Paling Sering Digunakan
            </div>
        </div>
        <div class="card-body" style="display:flex; justify-content:center;">
            <div class="chart-container-sm" style="max-width:280px;">
                <canvas id="chartObatTerlaris"></canvas>
            </div>
        </div>
    </div>

    {{-- Doughnut: Siswa per Jurusan --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                Distribusi Siswa per Jurusan
            </div>
        </div>
        <div class="card-body" style="display:flex; justify-content:center;">
            <div class="chart-container-sm" style="max-width:280px;">
                <canvas id="chartSiswaJurusan"></canvas>
            </div>
        </div>
    </div>

    {{-- Progress bars: Stok Obat Overview --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                Monitor Stok Obat
            </div>
            <a href="{{ route('obat.index') }}" class="btn btn-secondary btn-xs">Kelola</a>
        </div>
        <div class="card-body">
            @forelse ($obatStok as $item)
                @php
                    $pct = $stokMax > 0 ? round(($item->jumlah_stok / $stokMax) * 100) : 0;
                    $color = $item->jumlah_stok === 0 ? 'red' : ($item->jumlah_stok <= 10 ? 'orange' : ($item->jumlah_stok <= 30 ? 'blue' : 'green'));
                @endphp
                <div class="progress-row">
                    <span class="progress-label" title="{{ $item->nama_obat }}">{{ $item->nama_obat }}</span>
                    <div class="progress-track">
                        <div class="progress-bar {{ $color }}" data-width="{{ $pct }}"></div>
                    </div>
                    <span class="progress-value">
                        @if ($item->jumlah_stok === 0)
                            <span class="text-danger">0</span>
                        @elseif ($item->jumlah_stok <= 10)
                            <span class="text-warning">{{ $item->jumlah_stok }}</span>
                        @else
                            {{ $item->jumlah_stok }}
                        @endif
                        <span class="text-muted fs-sm">{{ $item->satuan }}</span>
                    </span>
                </div>
            @empty
                <p class="text-muted" style="text-align:center;">Belum ada data obat.</p>
            @endforelse
        </div>
    </div>
</div>

{{-- ═══════════════════ BOTTOM ROW ═══════════════════ --}}
<div class="two-col">
    {{-- Activity Feed --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Aktivitas Terbaru
            </div>
            <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary btn-xs">Lihat Semua</a>
        </div>
        <div class="card-body">
            <ul class="activity-feed">
                @forelse ($kunjunganTerbaru as $item)
                    <li class="activity-item">
                        <span class="activity-dot {{ $loop->first ? 'green' : ($loop->index < 3 ? 'blue' : '') }}"></span>
                        <div>
                            <div class="activity-text">
                                <strong>{{ $item->siswa->nama }}</strong>
                                <span class="text-muted">({{ $item->siswa->kelas }})</span>
                                berkunjung ke UKS — keluhan:
                                <em>{{ \Illuminate\Support\Str::limit($item->keluhan, 40) }}</em>
                                → diberikan <strong>{{ $item->obat->nama_obat }}</strong> ({{ $item->jumlah_obat }} {{ $item->obat->satuan }})
                            </div>
                            <div class="activity-time">{{ $item->tanggal_kunjungan->format('d/m/Y') }}</div>
                        </div>
                    </li>
                @empty
                    <li class="activity-item">
                        <div class="activity-text text-muted">Belum ada aktivitas kunjungan.</div>
                    </li>
                @endforelse
            </ul>
        </div>
    </div>

    {{-- Alert & Quick Stats --}}
    <div>
        {{-- Alert: Stok Menipis --}}
        @if ($obatMenipis->isNotEmpty())
        <div class="card" style="border-left: 4px solid var(--danger);">
            <div class="card-header" style="background: var(--danger-soft);">
                <div class="card-title" style="color: var(--danger);">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    Stok Menipis (≤ 10)
                </div>
                <span class="badge badge-danger">{{ $obatMenipis->count() }} item</span>
            </div>
            <div class="card-body" style="padding: 14px 22px;">
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>Obat</th><th>Sisa Stok</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($obatMenipis as $item)
                                <tr>
                                    <td>{{ $item->nama_obat }}</td>
                                    <td>
                                        <span class="badge {{ $item->jumlah_stok === 0 ? 'badge-danger' : 'badge-warning' }}">
                                            {{ $item->jumlah_stok }} {{ $item->satuan }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        {{-- Alert: Mendekati Kadaluarsa --}}
        @if ($obatKadaluarsa->isNotEmpty())
        <div class="card" style="border-left: 4px solid var(--warning);">
            <div class="card-header" style="background: var(--warning-soft);">
                <div class="card-title" style="color: var(--warning-dark);">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    Mendekati / Lewat Kadaluarsa
                </div>
                <span class="badge badge-warning">{{ $obatKadaluarsa->count() }} item</span>
            </div>
            <div class="card-body" style="padding: 14px 22px;">
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>Obat</th><th>Tanggal ED</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($obatKadaluarsa as $item)
                                <tr>
                                    <td>{{ $item->nama_obat }}</td>
                                    <td>
                                        <span class="badge {{ $item->tanggal_kadaluarsa->isPast() ? 'badge-danger' : 'badge-warning' }}">
                                            {{ $item->tanggal_kadaluarsa->format('d/m/Y') }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        {{-- Quick Stats card --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="12" width="4" height="9" rx="1"/><rect x="10" y="7" width="4" height="14" rx="1"/><rect x="17" y="3" width="4" height="18" rx="1"/></svg>
                    Ringkasan Periode
                </div>
            </div>
            <div class="card-body">
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div style="padding:14px; background:var(--slate-50); border-radius:var(--radius); text-align:center;">
                        <div class="stat-label">Hari Ini</div>
                        <div style="font-size:28px; font-weight:900; color:var(--primary-600);">{{ $kunjunganHariIni }}</div>
                        <div class="fs-sm text-muted">kunjungan</div>
                    </div>
                    <div style="padding:14px; background:var(--slate-50); border-radius:var(--radius); text-align:center;">
                        <div class="stat-label">Minggu Ini</div>
                        <div style="font-size:28px; font-weight:900; color:var(--info);">{{ $kunjunganMingguIni }}</div>
                        <div class="fs-sm text-muted">kunjungan</div>
                    </div>
                    <div style="padding:14px; background:var(--slate-50); border-radius:var(--radius); text-align:center;">
                        <div class="stat-label">Bulan Ini</div>
                        <div style="font-size:28px; font-weight:900; color:var(--success);">{{ $kunjunganBulanIni }}</div>
                        <div class="fs-sm text-muted">kunjungan</div>
                    </div>
                    <div style="padding:14px; background:var(--slate-50); border-radius:var(--radius); text-align:center;">
                        <div class="stat-label">Total Semua</div>
                        <div style="font-size:28px; font-weight:900; color:var(--slate-800);">{{ $totalKunjungan }}</div>
                        <div class="fs-sm text-muted">kunjungan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
@if (auth()->user()->isAdmin())
@php
    $chartPayload = [
        'harianLabels' => $kunjunganHarian->pluck('label'),
        'harianCounts' => $kunjunganHarian->pluck('count'),
        'bulananLabels' => $kunjunganBulanan->pluck('label'),
        'bulananCounts' => $kunjunganBulanan->pluck('count'),
        'obatLabels' => $obatTerlaris->pluck('nama_obat'),
        'obatCounts' => $obatTerlaris->pluck('kunjungan_count'),
        'jurusanLabels' => $siswaPerJurusan->pluck('jurusan'),
        'jurusanCounts' => $siswaPerJurusan->pluck('total'),
    ];
@endphp
<script type="application/json" id="dashboard-chart-data">@json($chartPayload)</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.progress-bar[data-width]').forEach(function (bar) {
        bar.style.width = bar.dataset.width + '%';
    });

    const chartData = JSON.parse(document.getElementById('dashboard-chart-data').textContent);
    const fontFamily = "'Inter', sans-serif";
    Chart.defaults.font.family = fontFamily;
    Chart.defaults.font.size = 12;
    const getThemeColor = name => getComputedStyle(document.documentElement).getPropertyValue(name).trim();
    Chart.defaults.color = getThemeColor('--slate-500');
    Chart.defaults.plugins.legend.labels.usePointStyle = true;
    Chart.defaults.plugins.legend.labels.pointStyleWidth = 8;

    const palette = ['#dc2626','#2563eb','#16a34a','#d97706','#7c3aed','#0891b2','#e11d48','#4f46e5'];

    // ── Kunjungan Harian (Line + Area) ──
    new Chart(document.getElementById('chartKunjunganHarian'), {
        type: 'line',
        data: {
            labels: chartData.harianLabels,
            datasets: [{
                label: 'Kunjungan',
                data: chartData.harianCounts,
                borderColor: '#dc2626',
                backgroundColor: 'rgba(220,38,38,.08)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#dc2626',
                pointRadius: 5,
                pointHoverRadius: 7,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 }, grid: { color: getThemeColor('--border') } },
                x: { grid: { display: false } }
            }
        }
    });

    // ── Kunjungan Bulanan (Bar) ──
    new Chart(document.getElementById('chartKunjunganBulanan'), {
        type: 'bar',
        data: {
            labels: chartData.bulananLabels,
            datasets: [{
                label: 'Kunjungan',
                data: chartData.bulananCounts,
                backgroundColor: ['rgba(220,38,38,.75)','rgba(37,99,235,.75)','rgba(22,163,74,.75)','rgba(217,119,6,.75)','rgba(124,58,237,.75)','rgba(14,165,233,.75)'],
                borderRadius: 8,
                borderSkipped: false,
                barPercentage: 0.6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 }, grid: { color: getThemeColor('--border') } },
                x: { grid: { display: false } }
            }
        }
    });

    // ── Obat Terlaris (Doughnut) ──
    new Chart(document.getElementById('chartObatTerlaris'), {
        type: 'doughnut',
        data: {
            labels: chartData.obatLabels,
            datasets: [{
                data: chartData.obatCounts,
                backgroundColor: palette,
                borderWidth: 2,
                borderColor: getThemeColor('--surface'),
                hoverOffset: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            cutout: '62%',
            plugins: {
                legend: { position: 'bottom', labels: { padding: 12, font: { size: 11 } } }
            }
        }
    });

    // ── Siswa per Jurusan (Doughnut) ──
    new Chart(document.getElementById('chartSiswaJurusan'), {
        type: 'doughnut',
        data: {
            labels: chartData.jurusanLabels,
            datasets: [{
                data: chartData.jurusanCounts,
                backgroundColor: palette.slice(1),
                borderWidth: 2,
                borderColor: getThemeColor('--surface'),
                hoverOffset: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            cutout: '62%',
            plugins: {
                legend: { position: 'bottom', labels: { padding: 12, font: { size: 11 } } }
            }
        }
    });

    document.addEventListener('themechange', function () {
        const textColor = getThemeColor('--slate-500');
        const borderColor = getThemeColor('--border');
        const surfaceColor = getThemeColor('--surface');
        Chart.defaults.color = textColor;

        Object.keys(Chart.instances).forEach(function (id) {
            const chart = Chart.instances[id];
            Object.keys(chart.options.scales || {}).forEach(function (axis) {
                const scale = chart.options.scales[axis];
                if (scale.grid) scale.grid.color = borderColor;
            });
            if (chart.options.plugins.legend) chart.options.plugins.legend.labels.color = textColor;
            if (chart.config.type === 'doughnut') {
                chart.data.datasets.forEach(function (dataset) {
                    dataset.borderColor = surfaceColor;
                });
            }
            chart.update();
        });
    });
});
</script>
@endif
@endpush
