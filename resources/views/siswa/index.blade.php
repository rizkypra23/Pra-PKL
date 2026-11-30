@extends(auth()->user()->isAdmin() ? 'layouts.app' : 'layouts.user')

@section('title', 'Data Siswa')
@section('header', 'Data Siswa')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">Daftar Siswa</div>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('siswa.create') }}" class="btn btn-primary">+ Tambah Siswa</a>
        @endif
    </div>
    <div class="card-body">
        <form action="{{ route('siswa.index') }}" method="GET" class="filter-bar">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama, kelas, no HP...">
            <select name="jurusan" class="form-control">
                <option value="">Semua Jurusan</option>
                @foreach ($jurusanList as $jurusan)
                    <option value="{{ $jurusan }}" {{ request('jurusan') === $jurusan ? 'selected' : '' }}>{{ $jurusan }}</option>
                @endforeach
            </select>
            <select name="jenis_kelamin" class="form-control">
                <option value="">Semua Jenis Kelamin</option>
                <option value="Laki-laki" {{ request('jenis_kelamin') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ request('jenis_kelamin') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
            @if (request()->hasAny(['q', 'jurusan', 'jenis_kelamin']))
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>Jenis Kelamin</th>
                        <th>No. HP</th>
                        <th>Kunjungan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswa as $item)
                        <tr>
                            <td>{{ $siswa->firstItem() + $loop->index }}</td>
                            <td><strong>{{ $item->nama }}</strong></td>
                            <td>{{ $item->kelas }}</td>
                            <td>{{ $item->jurusan }}</td>
                            <td>{{ $item->jenis_kelamin }}</td>
                            <td>{{ $item->no_hp }}</td>
                            <td><span class="badge badge-info">{{ $item->kunjungan_count }}x</span></td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('siswa.show', $item) }}" class="btn btn-secondary btn-sm">Detail</a>
                                    @if (auth()->user()->isAdmin())
                                        <a href="{{ route('siswa.edit', $item) }}" class="btn btn-warning btn-sm">Ubah</a>
                                        <form action="{{ route('siswa.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus siswa ini? Riwayat kunjungannya juga akan terhapus.')">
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
                            <td colspan="8" style="text-align:center; color:var(--muted);">Data siswa tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($siswa->hasPages())
            <div class="pagination-wrap">
                <span style="font-size:13px; color:var(--muted);">
                    Menampilkan {{ $siswa->firstItem() }}-{{ $siswa->lastItem() }} dari {{ $siswa->total() }} data
                </span>
                <div class="actions">
                    @if ($siswa->onFirstPage())
                        <span class="btn btn-secondary btn-sm" style="opacity:0.5; pointer-events:none;">&laquo; Sebelumnya</span>
                    @else
                        <a href="{{ $siswa->previousPageUrl() }}" class="btn btn-secondary btn-sm">&laquo; Sebelumnya</a>
                    @endif
                    @if ($siswa->hasMorePages())
                        <a href="{{ $siswa->nextPageUrl() }}" class="btn btn-secondary btn-sm">Berikutnya &raquo;</a>
                    @else
                        <span class="btn btn-secondary btn-sm" style="opacity:0.5; pointer-events:none;">Berikutnya &raquo;</span>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

