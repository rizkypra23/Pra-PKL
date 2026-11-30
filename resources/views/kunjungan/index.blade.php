@extends(auth()->user()->isAdmin() ? 'layouts.app' : 'layouts.user')

@section('title', 'Kunjungan UKS')
@section('header', 'Riwayat Kunjungan UKS')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">Daftar Kunjungan Siswa ke UKS</div>
        <div class="actions">
            <a href="{{ route('kunjungan.export.excel', request()->query()) }}" class="btn btn-success btn-sm">Export Excel</a>
            <a href="{{ route('kunjungan.export.pdf', request()->query()) }}" target="_blank" class="btn btn-secondary btn-sm">Export PDF / Cetak</a>
            <a href="{{ route('kunjungan.create') }}" class="btn btn-primary">+ Catat Kunjungan</a>
        </div>
    </div>
    <div class="card-body">
        <form action="{{ route('kunjungan.index') }}" method="GET" class="filter-bar">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari siswa, obat, keluhan...">
            <select name="siswa_id" class="form-control">
                <option value="">Semua Siswa</option>
                @foreach ($siswaList as $s)
                    <option value="{{ $s->id }}" {{ (string) request('siswa_id') === (string) $s->id ? 'selected' : '' }}>{{ $s->nama }} ({{ $s->kelas }})</option>
                @endforeach
            </select>
            <select name="obat_id" class="form-control">
                <option value="">Semua Obat</option>
                @foreach ($obatList as $o)
                    <option value="{{ $o->id }}" {{ (string) request('obat_id') === (string) $o->id ? 'selected' : '' }}>{{ $o->nama_obat }}</option>
                @endforeach
            </select>
            <input type="date" name="dari_tanggal" value="{{ request('dari_tanggal') }}" class="form-control" title="Dari tanggal">
            <input type="date" name="sampai_tanggal" value="{{ request('sampai_tanggal') }}" class="form-control" title="Sampai tanggal">
            <button type="submit" class="btn btn-secondary">Filter</button>
            @if (request()->hasAny(['q', 'siswa_id', 'obat_id', 'dari_tanggal', 'sampai_tanggal']))
                <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Siswa</th>
                        <th>Keluhan</th>
                        <th>Obat Diberikan</th>
                        <th>Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kunjungan as $item)
                        <tr>
                            <td>{{ $kunjungan->firstItem() + $loop->index }}</td>
                            <td>{{ $item->tanggal_kunjungan->format('d/m/Y') }}</td>
                            <td>
                                <strong>{{ $item->siswa->nama }}</strong><br>
                                <span style="font-size:12px; color:var(--muted);">{{ $item->siswa->kelas }}</span>
                            </td>
                            <td>{{ \Illuminate\Support\Str::limit($item->keluhan, 50) }}</td>
                            <td>{{ $item->obat->nama_obat ?? '-' }}</td>
                            <td><span class="badge badge-info">{{ $item->jumlah_obat }} {{ $item->obat->satuan }}</span></td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('kunjungan.show', $item) }}" class="btn btn-secondary btn-sm">Detail</a>
                                    <a href="{{ route('kunjungan.edit', $item) }}" class="btn btn-warning btn-sm">Ubah</a>
                                    <form action="{{ route('kunjungan.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus kunjungan ini? Stok obat akan dikembalikan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center; color:var(--muted);">Belum ada data kunjungan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($kunjungan->hasPages())
            <div class="pagination-wrap">
                <span style="font-size:13px; color:var(--muted);">
                    Menampilkan {{ $kunjungan->firstItem() }}-{{ $kunjungan->lastItem() }} dari {{ $kunjungan->total() }} data
                </span>
                <div class="actions">
                    @if ($kunjungan->onFirstPage())
                        <span class="btn btn-secondary btn-sm" style="opacity:0.5; pointer-events:none;">&laquo; Sebelumnya</span>
                    @else
                        <a href="{{ $kunjungan->previousPageUrl() }}" class="btn btn-secondary btn-sm">&laquo; Sebelumnya</a>
                    @endif
                    @if ($kunjungan->hasMorePages())
                        <a href="{{ $kunjungan->nextPageUrl() }}" class="btn btn-secondary btn-sm">Berikutnya &raquo;</a>
                    @else
                        <span class="btn btn-secondary btn-sm" style="opacity:0.5; pointer-events:none;">Berikutnya &raquo;</span>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

