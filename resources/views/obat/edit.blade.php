@extends(auth()->user()->isAdmin() ? 'layouts.app' : 'layouts.user')

@section('title', 'Ubah Obat')
@section('header', 'Ubah Data Obat & P3K')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">Form Ubah Obat: {{ $obat->nama_obat }}</div>
        <a href="{{ route('obat.index') }}" class="btn btn-secondary btn-sm">&larr; Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ route('obat.update', $obat) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="nama_obat">Nama Obat / Perlengkapan</label>
                    <input type="text" id="nama_obat" name="nama_obat" value="{{ old('nama_obat', $obat->nama_obat) }}" class="form-control @error('nama_obat') is-invalid @enderror" required>
                    @error('nama_obat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="kategori">Kategori</label>
                    <input type="text" id="kategori" name="kategori" value="{{ old('kategori', $obat->kategori) }}" class="form-control @error('kategori') is-invalid @enderror" required>
                    @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="jumlah_stok">Jumlah Stok</label>
                    <input type="number" id="jumlah_stok" name="jumlah_stok" min="0" value="{{ old('jumlah_stok', $obat->jumlah_stok) }}" class="form-control @error('jumlah_stok') is-invalid @enderror" required>
                    @error('jumlah_stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="satuan">Satuan</label>
                    <input type="text" id="satuan" name="satuan" value="{{ old('satuan', $obat->satuan) }}" class="form-control @error('satuan') is-invalid @enderror" required>
                    @error('satuan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="tanggal_kadaluarsa">Tanggal Kadaluarsa</label>
                    <input type="date" id="tanggal_kadaluarsa" name="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa', $obat->tanggal_kadaluarsa->format('Y-m-d')) }}" class="form-control @error('tanggal_kadaluarsa') is-invalid @enderror" required>
                    @error('tanggal_kadaluarsa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="foto">Ganti Foto Obat (Opsional)</label>
                    <input type="file" id="foto" name="foto" accept="image/*" class="form-control @error('foto') is-invalid @enderror">
                    @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @if ($obat->foto)
                        <div style="margin-top:8px;">
                            <img src="{{ asset('storage/' . $obat->foto) }}" alt="{{ $obat->nama_obat }}" class="thumb">
                        </div>
                    @endif
                </div>
            </div>

            <div class="actions" style="margin-top:8px;">
                <button type="submit" class="btn btn-primary">Perbarui Obat</button>
                <a href="{{ route('obat.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

