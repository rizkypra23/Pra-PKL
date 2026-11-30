@extends(auth()->user()->isAdmin() ? 'layouts.app' : 'layouts.user')

@section('title', 'Detail Kunjungan')
@section('header', 'Detail Kunjungan UKS')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">Detail Kunjungan #{{ $kunjungan->id }}</div>
        <div class="actions">
            <a href="{{ route('kunjungan.edit', $kunjungan) }}" class="btn btn-warning btn-sm">Ubah</a>
            <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary btn-sm">&larr; Kembali</a>
        </div>
    </div>
    <div class="card-body">
        <div class="form-grid" style="margin-bottom:16px;">
            <div><strong>Tanggal Kunjungan:</strong> {{ $kunjungan->tanggal_kunjungan->format('d/m/Y') }}</div>
            <div><strong>Nama Siswa:</strong> {{ $kunjungan->siswa->nama }} ({{ $kunjungan->siswa->kelas }})</div>
            <div><strong>Obat Diberikan:</strong> {{ $kunjungan->obat->nama_obat ?? '-' }}</div>
            <div><strong>Jumlah Obat:</strong> {{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat->satuan }}</div>
        </div>
        <div>
            <strong>Keluhan:</strong>
            <p style="margin-top:6px; padding:12px; background:#f8fafc; border-radius:8px; border:1px solid var(--border);">
                {{ $kunjungan->keluhan }}
            </p>
        </div>
    </div>
</div>
@endsection

