@extends('layouts.app')

@section('title', 'Pengaturan')
@section('header', 'Pengaturan')
@section('breadcrumb', 'UKS PPLG / Pengaturan')

@section('content')
<div class="settings-grid">
    <section class="card">
        <div class="card-header">
            <div class="card-title">Tampilan aplikasi</div>
        </div>
        <div class="card-body">
            <p class="text-muted settings-description">Pilih tema yang digunakan di seluruh halaman aplikasi ini pada perangkat Anda.</p>
            <div class="theme-choices" role="group" aria-label="Pilih tema">
                <button type="button" class="theme-choice" data-theme-choice="light" aria-pressed="false">
                    <span class="theme-preview theme-preview-light" aria-hidden="true"></span>
                    <span>Mode terang</span>
                </button>
                <button type="button" class="theme-choice" data-theme-choice="dark" aria-pressed="false">
                    <span class="theme-preview theme-preview-dark" aria-hidden="true"></span>
                    <span>Mode gelap</span>
                </button>
            </div>
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <div class="card-title">Media utama dashboard</div>
        </div>
        <div class="card-body">
            <p class="text-muted settings-description">Tambahkan foto atau video yang akan tampil di bagian atas dashboard admin. Maksimal 50 MB.</p>

            @if ($mediaUrl)
                <div class="settings-media-preview">
                    @if ($mediaType === 'video')
                        <video src="{{ $mediaUrl }}" controls class="dashboard-media"></video>
                    @else
                        <img src="{{ $mediaUrl }}" alt="Media utama dashboard saat ini" class="dashboard-media">
                    @endif
                </div>
            @endif

            <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label" for="media">Pilih foto atau video</label>
                    <input
                        type="file"
                        id="media"
                        name="media"
                        class="form-control"
                        accept="image/jpeg,image/png,image/webp,video/mp4,video/webm"
                    >
                    <small class="text-muted">Format: JPG, PNG, WebP, MP4, atau WebM.</small>
                </div>

                @if ($mediaUrl)
                    <div class="form-group settings-remove-media">
                        <input type="checkbox" id="remove_media" name="remove_media" value="1">
                        <label for="remove_media">Hapus media saat ini</label>
                    </div>
                @endif

                <button type="submit" class="btn btn-primary">Simpan pengaturan</button>
            </form>
        </div>
    </section>
</div>
@endsection
