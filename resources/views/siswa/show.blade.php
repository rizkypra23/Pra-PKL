@extends(auth()->user()->isAdmin() ? 'layouts.app' : 'layouts.user')

@section('title', 'Detail Siswa')
@section('header', 'Detail Siswa & Riwayat Kunjungan')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">{{ $siswa->nama }}</div>
        <div class="actions">
            @if (auth()->user()->isAdmin())
                <a href="{{ route('siswa.edit', $siswa) }}" class="btn btn-warning btn-sm">Ubah</a>
            @endif
            <a href="{{ route('siswa.index') }}" class="btn btn-secondary btn-sm">&larr; Kembali</a>
        </div>
    </div>
    <div class="card-body">
        <div class="form-grid">
            <div><strong>Kelas:</strong> {{ $siswa->kelas }}</div>
            <div><strong>Jurusan:</strong> {{ $siswa->jurusan }}</div>
            <div><strong>Jenis Kelamin:</strong> {{ $siswa->jenis_kelamin }}</div>
            <div><strong>No. HP:</strong> {{ $siswa->no_hp }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">Riwayat Kunjungan ke UKS ({{ $siswa->kunjungan->count() }})</div>
        <a href="{{ route('kunjungan.create') }}" class="btn btn-primary btn-sm">+ Catat Kunjungan</a>
    </div>
    <div class="card-body table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Keluhan</th>
                    <th>Obat Diberikan</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($siswa->kunjungan as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->tanggal_kunjungan->format('d/m/Y') }}</td>
                        <td>{{ $item->keluhan }}</td>
                        <td>{{ $item->obat->nama_obat }}</td>
                        <td>{{ $item->jumlah_obat }} {{ $item->obat->satuan }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; color:var(--muted);">Siswa ini belum memiliki riwayat kunjungan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

