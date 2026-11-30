@extends(auth()->user()->isAdmin() ? 'layouts.app' : 'layouts.user')

@section('title', 'Tambah Siswa')
@section('header', 'Tambah Data Siswa')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">Form Tambah Siswa</div>
        <a href="{{ route('siswa.index') }}" class="btn btn-secondary btn-sm">&larr; Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ route('siswa.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" class="form-control @error('nama') is-invalid @enderror" placeholder="Contoh: Ahmad Fauzan" required>
                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="kelas">Kelas</label>
                    <input type="text" id="kelas" name="kelas" value="{{ old('kelas') }}" class="form-control @error('kelas') is-invalid @enderror" placeholder="Contoh: XI PPLG 1" required>
                    @error('kelas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="jurusan">Jurusan</label>
                    <input type="text" id="jurusan" name="jurusan" value="{{ old('jurusan') }}" class="form-control @error('jurusan') is-invalid @enderror" placeholder="Contoh: PPLG" required>
                    @error('jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="jenis_kelamin">Jenis Kelamin</label>
                    <select id="jenis_kelamin" name="jenis_kelamin" class="form-control @error('jenis_kelamin') is-invalid @enderror" required>
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="no_hp">No. HP Siswa / Orang Tua</label>
                    <input type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" inputmode="numeric" pattern="[0-9]+" maxlength="20" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="form-control @error('no_hp') is-invalid @enderror" placeholder="Contoh: 081234567890" required>
                    @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="actions" style="margin-top:8px;">
                <button type="submit" class="btn btn-primary">Simpan Data</button>
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

