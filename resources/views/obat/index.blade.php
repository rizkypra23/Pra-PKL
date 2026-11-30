@extends(auth()->user()->isAdmin() ? 'layouts.app' : 'layouts.user')

@section('title', 'Data Obat')
@section('header', 'Data Obat & Perlengkapan P3K')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">Daftar Obat &amp; Perlengkapan P3K</div>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('obat.create') }}" class="btn btn-primary">+ Tambah Obat</a>
        @endif
    </div>
    <div class="card-body">
        <form action="{{ route('obat.index') }}" method="GET" class="filter-bar">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama obat, kategori...">
            <select name="kategori" class="form-control">
                <option value="">Semua Kategori</option>
                @foreach ($kategoriList as $kat)
                    <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                @endforeach
            </select>
            <select name="status_stok" class="form-control">
                <option value="">Semua Status Stok</option>
                <option value="aman" {{ request('status_stok') === 'aman' ? 'selected' : '' }}>Stok Aman (&gt; 10)</option>
                <option value="menipis" {{ request('status_stok') === 'menipis' ? 'selected' : '' }}>Stok Menipis (1-10)</option>
                <option value="habis" {{ request('status_stok') === 'habis' ? 'selected' : '' }}>Stok Habis (0)</option>
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
            @if (request()->hasAny(['q', 'kategori', 'status_stok']))
                <a href="{{ route('obat.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Obat</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Kadaluarsa</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($obat as $item)
                        <tr>
                            <td>{{ $obat->firstItem() + $loop->index }}</td>
                            <td>
                                @if ($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_obat }}" class="thumb">
                                @else
                                    <span class="badge badge-muted">-</span>
                                @endif
                            </td>
                            <td><strong>{{ $item->nama_obat }}</strong></td>
                            <td>{{ $item->kategori }}</td>
                            <td>
                                @if ($item->jumlah_stok === 0)
                                    <span class="badge badge-danger">Habis (0 {{ $item->satuan }})</span>
                                @elseif ($item->jumlah_stok <= 10)
                                    <span class="badge badge-warning">{{ $item->jumlah_stok }} {{ $item->satuan }}</span>
                                @else
                                    <span class="badge badge-success">{{ $item->jumlah_stok }} {{ $item->satuan }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $item->tanggal_kadaluarsa->format('d/m/Y') }}
                                @if ($item->tanggal_kadaluarsa->isPast())
                                    <span class="badge badge-danger">Kadaluarsa</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('obat.show', $item) }}" class="btn btn-secondary btn-sm">Detail</a>
                                    @if (auth()->user()->isAdmin())
                                        <a href="{{ route('obat.edit', $item) }}" class="btn btn-warning btn-sm">Ubah</a>
                                        <form action="{{ route('obat.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus obat ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center; color:var(--muted);">Data obat tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($obat->hasPages())
            <div class="pagination-wrap">
                <span style="font-size:13px; color:var(--muted);">
                    Menampilkan {{ $obat->firstItem() }}-{{ $obat->lastItem() }} dari {{ $obat->total() }} data
                </span>
                <div class="actions">
                    @if ($obat->onFirstPage())
                        <span class="btn btn-secondary btn-sm" style="opacity:0.5; pointer-events:none;">&laquo; Sebelumnya</span>
                    @else
                        <a href="{{ $obat->previousPageUrl() }}" class="btn btn-secondary btn-sm">&laquo; Sebelumnya</a>
                    @endif
                    @if ($obat->hasMorePages())
                        <a href="{{ $obat->nextPageUrl() }}" class="btn btn-secondary btn-sm">Berikutnya &raquo;</a>
                    @else
                        <span class="btn btn-secondary btn-sm" style="opacity:0.5; pointer-events:none;">Berikutnya &raquo;</span>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

