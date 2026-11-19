
{{-- resources/views/admin/pendaftaran/config.blade.php --}}
@extends('layouts.admin')

@section('title', 'Konfigurasi Pendaftaran - Admin FPCI UNEJ')
@section('page-title', 'Konfigurasi Pendaftaran')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pendaftaran.css') }}?v=3">
@endpush

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show config-alert">
    <i class="bi bi-check-circle-fill me-2"></i>
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show config-alert">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="config-page">

    <div class="admin-card config-card">

        {{-- Header --}}
        <div class="config-header">
            <div class="config-heading">
                <div class="config-heading-icon">
                    <i class="bi bi-sliders"></i>
                </div>

                <div>
                    <h4>Pengaturan Pendaftaran</h4>
                    <p>Kelola status dan informasi pembukaan pendaftaran anggota.</p>
                </div>
            </div>

            <a href="{{ route('admin.pendaftaran.index') }}"
               class="config-back-button">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>
        </div>

        {{-- Informasi --}}
        <div class="config-info">
            <div class="config-info-icon">
                <i class="bi bi-info-circle-fill"></i>
            </div>

            <div>
                <h6>Informasi Pendaftaran</h6>
                <p>
                    Pendaftaran akan ditampilkan pada halaman publik
                    apabila memenuhi ketentuan berikut:
                </p>

                <ul>
                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        Tombol Buka Pendaftaran diaktifkan.
                    </li>
                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        Terdapat periode pendaftaran yang aktif.
                    </li>
                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        Tanggal periode pendaftaran masih berlangsung.
                    </li>
                </ul>
            </div>
        </div>

        {{-- Form --}}
        <form id="configForm"
              action="{{ route('admin.pendaftaran.config.update') }}"
              method="POST">

            @csrf
            @method('PUT')

            {{-- Status Pendaftaran --}}
            <div class="config-section">

                <div class="config-section-title">
                    <i class="bi bi-toggle-on"></i>
                    <div>
                        <h5>Status Pendaftaran</h5>
                        <p>Atur apakah pendaftaran dapat diakses oleh publik.</p>
                    </div>
                </div>

                <div class="config-status-box">

                    <div class="config-status-description">
                        <div class="config-status-icon">
                            <i class="bi bi-door-open-fill"></i>
                        </div>

                        <div>
                            <strong>Buka Pendaftaran</strong>
                            <small>
                                Aktifkan agar formulir pendaftaran tersedia
                                untuk calon anggota.
                            </small>
                        </div>
                    </div>

                    <div class="form-check form-switch config-switch">
                        <input
                            type="checkbox"
                            name="is_open"
                            value="1"
                            class="form-check-input"
                            id="is_open"
                            {{ ($config->is_open ?? 0) == 1 ? 'checked' : '' }}
                        >
                    </div>

                </div>

                <div class="config-warning">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    Jika pendaftaran dinonaktifkan, seluruh periode aktif
                    akan otomatis dinonaktifkan.
                </div>

            </div>

            {{-- Teks Selamat Datang --}}
            <div class="config-section">

                <div class="config-section-title">
                    <i class="bi bi-chat-square-text"></i>
                    <div>
                        <h5>Teks Selamat Datang</h5>
                        <p>Pesan pembuka yang ditampilkan pada halaman pendaftaran.</p>
                    </div>
                </div>

                <label for="welcome_text" class="config-label">
                    Pesan Selamat Datang
                </label>

                <textarea
                    name="welcome_text"
                    id="welcome_text"
                    class="form-control config-textarea"
                    rows="5"
                    placeholder="Tuliskan pesan selamat datang untuk calon anggota FPCI UNEJ..."
                >{{ old('welcome_text', $config->welcome_text ?? '') }}</textarea>

                <small class="config-helper">
                    <i class="bi bi-lightbulb"></i>
                    Gunakan kalimat yang informatif dan ramah untuk calon anggota.
                </small>

            </div>

            {{-- Teks Penutupan --}}
            <div class="config-section">

                <div class="config-section-title">
                    <i class="bi bi-calendar-x"></i>
                    <div>
                        <h5>Teks Penutupan</h5>
                        <p>Pesan yang ditampilkan ketika pendaftaran telah ditutup.</p>
                    </div>
                </div>

                <label for="closing_text" class="config-label">
                    Pesan Penutupan
                </label>

                <textarea
                    name="closing_text"
                    id="closing_text"
                    class="form-control config-textarea"
                    rows="5"
                    placeholder="Tuliskan informasi bahwa pendaftaran telah ditutup..."
                >{{ old('closing_text', $config->closing_text ?? '') }}</textarea>

                <small class="config-helper">
                    <i class="bi bi-lightbulb"></i>
                    Berikan informasi penutupan dan arahan kepada calon anggota.
                </small>

            </div>

            {{-- Footer --}}
            <div class="config-footer">

                <div class="config-footer-note">
                    <i class="bi bi-shield-check"></i>
                    Pastikan informasi sudah benar sebelum disimpan.
                </div>

                <button type="submit" class="config-save-button">
                    <i class="bi bi-save"></i>
                    Simpan Konfigurasi
                </button>

            </div>

        </form>

    </div>

</div>

<script>
document.getElementById('configForm')?.addEventListener('submit', function(e) {

    const isOpen = document.getElementById('is_open').checked;

    if (!isOpen) {
        const confirmation = confirm(
            'Menonaktifkan pendaftaran akan otomatis menonaktifkan semua periode. Lanjutkan?'
        );

        if (!confirmation) {
            e.preventDefault();
        }
    }

});
</script>

@endsection
