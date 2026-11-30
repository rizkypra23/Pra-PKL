@extends(auth()->user()->isAdmin() ? 'layouts.app' : 'layouts.user')

@section('title', 'Ubah Kunjungan')
@section('header', 'Ubah Data Kunjungan UKS')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">Form Ubah Kunjungan #{{ $kunjungan->id }}</div>
        <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary btn-sm">&larr; Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ route('kunjungan.update', $kunjungan) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="siswa_id">Siswa yang Berkunjung</label>
                    <select id="siswa_id" name="siswa_id" class="form-control @error('siswa_id') is-invalid @enderror" required>
                        @foreach ($siswaList as $s)
                            <option value="{{ $s->id }}" {{ (string) old('siswa_id', $kunjungan->siswa_id) === (string) $s->id ? 'selected' : '' }}>
                                {{ $s->nama }} ({{ $s->kelas }})
                            </option>
                        @endforeach
                    </select>
                    @error('siswa_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="tanggal_kunjungan">Tanggal Kunjungan</label>
                    <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan', $kunjungan->tanggal_kunjungan->format('Y-m-d')) }}" class="form-control @error('tanggal_kunjungan') is-invalid @enderror" required>
                    @error('tanggal_kunjungan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="obat_id">Obat yang Diberikan</label>
                    <select id="obat_id" name="obat_id" class="form-control @error('obat_id') is-invalid @enderror" required>
                        @foreach ($obatList as $o)
                            <option value="{{ $o->id }}" {{ (string) old('obat_id', $kunjungan->obat_id) === (string) $o->id ? 'selected' : '' }}>
                                {{ $o->nama_obat }} (Stok: {{ $o->jumlah_stok }} {{ $o->satuan }})
                            </option>
                        @endforeach
                    </select>
                    @error('obat_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="jumlah_obat">Jumlah Obat Diberikan</label>
                    <input type="number" id="jumlah_obat" name="jumlah_obat" min="1" value="{{ old('jumlah_obat', $kunjungan->jumlah_obat) }}" class="form-control @error('jumlah_obat') is-invalid @enderror" required>
                    @error('jumlah_obat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="keluhan">Keluhan Siswa</label>
                <textarea id="keluhan" name="keluhan" rows="3" class="form-control @error('keluhan') is-invalid @enderror" required>{{ old('keluhan', $kunjungan->keluhan) }}</textarea>
                @error('keluhan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">Perbarui Kunjungan</button>
                <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

