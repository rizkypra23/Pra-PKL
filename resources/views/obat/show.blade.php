@extends(auth()->user()->isAdmin() ? 'layouts.app' : 'layouts.user')

@section('title', 'Detail Obat')
@section('header', 'Detail Obat & Riwayat Pemberian')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">{{ $obat->nama_obat }}</div>
        <div class="actions">
            @if (auth()->user()->isAdmin())
                <a href="{{ route('obat.edit', $obat) }}" class="btn btn-warning btn-sm">Ubah</a>
            @endif
            <a href="{{ route('obat.index') }}" class="btn btn-secondary btn-sm">&larr; Kembali</a>
        </div>
    </div>
    <div class="card-body" style="display:flex; gap:20px; flex-wrap:wrap; align-items:center;">
        @if ($obat->foto)
            <img src="{{ asset('storage/' . $obat->foto) }}" alt="{{ $obat->nama_obat }}" style="width:100px; height:100px; object-fit:cover; border-radius:10px; border:1px solid var(--border);">
        @endif
        <div class="form-grid" style="flex:1;">
            <div><strong>Kategori:</strong> {{ $obat->kategori }}</div>
            <div><strong>Stok Tersedia:</strong> {{ $obat->jumlah_stok }} {{ $obat->satuan }}</div>
            <div><strong>Tanggal Kadaluarsa:</strong> {{ $obat->tanggal_kadaluarsa->format('d/m/Y') }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">Riwayat Pemberian Obat ({{ $obat->kunjungan->count() }})</div>
    </div>
    <div class="card-body table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Keluhan</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($obat->kunjungan as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->tanggal_kunjungan->format('d/m/Y') }}</td>
                        <td>{{ $item->siswa->nama }}</td>
                        <td>{{ $item->siswa->kelas }}</td>
                        <td>{{ $item->keluhan }}</td>
                        <td>{{ $item->jumlah_obat }} {{ $obat->satuan }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; color:var(--muted);">Obat ini belum pernah diberikan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

