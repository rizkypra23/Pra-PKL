@extends(auth()->user()->isAdmin() ? 'layouts.app' : 'layouts.user')

@section('title', 'Catat Kunjungan')
@section('header', 'Catat Kunjungan UKS')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">Form Kunjungan &amp; Pemberian Obat</div>
        <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary btn-sm">&larr; Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ route('kunjungan.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="siswa_nama">Nama Siswa yang Berkunjung</label>
                    <input
                        type="text"
                        id="siswa_nama"
                        name="siswa_nama"
                        value="{{ old('siswa_nama') }}"
                        class="form-control @error('siswa_nama') is-invalid @enderror"
                        list="daftar-siswa"
                        placeholder="Ketik nama siswa"
                        autocomplete="off"
                        required
                    >
                    <datalist id="daftar-siswa">
                        @foreach ($siswaList as $s)
                            <option value="{{ $s->nama }}"></option>
                        @endforeach
                    </datalist>
                    <small class="text-muted">Ketik nama siswa yang sudah terdaftar.</small>
                    @error('siswa_nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="tanggal_kunjungan">Tanggal Kunjungan</label>
                    <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan', now()->format('Y-m-d')) }}" class="form-control @error('tanggal_kunjungan') is-invalid @enderror" required>
                    @error('tanggal_kunjungan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="obat_id">Obat yang Diberikan</label>
                    <select id="obat_id" name="obat_id" class="form-control @error('obat_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Obat --</option>
                        @foreach ($obatList as $o)
                            <option value="{{ $o->id }}" {{ (string) old('obat_id') === (string) $o->id ? 'selected' : '' }} {{ $o->jumlah_stok <= 0 ? 'disabled' : '' }}>
                                {{ $o->nama_obat }} (Stok: {{ $o->jumlah_stok }} {{ $o->satuan }})
                            </option>
                        @endforeach
                    </select>
                    @error('obat_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="jumlah_obat">Jumlah Obat Diberikan</label>
                    <input type="number" id="jumlah_obat" name="jumlah_obat" min="1" value="{{ old('jumlah_obat', 1) }}" class="form-control @error('jumlah_obat') is-invalid @enderror" required>
                    @error('jumlah_obat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="keluhan">Keluhan Siswa</label>
                <textarea id="keluhan" name="keluhan" rows="3" class="form-control @error('keluhan') is-invalid @enderror" placeholder="Contoh: Demam dan pusing sejak pagi" required>{{ old('keluhan') }}</textarea>
                @error('keluhan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">Simpan Kunjungan</button>
                <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

