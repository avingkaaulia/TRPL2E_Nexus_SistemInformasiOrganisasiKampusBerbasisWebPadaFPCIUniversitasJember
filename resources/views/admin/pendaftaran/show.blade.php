
{{-- resources/views/admin/pendaftaran/show.blade.php --}}
@extends('layouts.admin')

@section('title', 'Detail Pendaftaran - Admin FPCI UNEJ')
@section('page-title', 'Detail Pendaftaran')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/detail-pendaftaran.css') }}">
@endpush

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@php
    $status = strtolower($pendaftaran->status ?? 'menunggu');

    $statusClass = match($status) {
        'diterima' => 'status-diterima',
        'ditolak' => 'status-ditolak',
        default => 'status-menunggu'
    };

    $statusLabel = ucfirst($status);
@endphp

<div class="registration-detail-page">

    {{-- HEADER DETAIL --}}
    <div class="registration-detail-header">
        <div class="registration-detail-heading">
            <div class="detail-heading-icon">
                <i class="bi bi-person-badge"></i>
            </div>

            <div>
                <h4>Detail Pendaftar</h4>
                <p>Informasi lengkap dan dokumen pendaftaran anggota</p>
            </div>
        </div>

        <a href="{{ route('admin.pendaftaran.index') }}" class="detail-back-btn">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- CONTENT --}}
    <div class="registration-detail-grid">

        {{-- KOLOM KIRI: DATA PENDAFTAR --}}
        <div class="detail-panel">

            <div class="detail-panel-header">
                <div class="detail-panel-title">
                    <i class="bi bi-person-lines-fill"></i>
                    <h5>Informasi Pendaftar</h5>
                </div>

                <span class="detail-status {{ $statusClass }}">
                    {{ $statusLabel }}
                </span>
            </div>

            <div class="detail-info-list">

                {{-- Field Dinamis --}}
                @foreach($formFields as $field)
                    @php
                        $value = $pendaftaran->{$field->field_name} ?? '-';
                    @endphp

                    <div class="detail-info-row">
                        <div class="detail-info-label">
                            {{ $field->field_label }}
                        </div>

                        <div class="detail-info-value">
                            @if($field->field_type == 'textarea')
                                {!! nl2br(e($value)) !!}
                            @else
                                {{ $value }}
                            @endif
                        </div>
                    </div>
                @endforeach

                {{-- Periode --}}
                <div class="detail-info-row">
                    <div class="detail-info-label">
                        Periode Pendaftaran
                    </div>

                    <div class="detail-info-value">
                        {{ $pendaftaran->periode->nama_periode ?? '-' }}
                        ({{ $pendaftaran->periode->tahun_ajaran ?? '-' }})
                    </div>
                </div>

                {{-- Status --}}
                <div class="detail-info-row">
                    <div class="detail-info-label">
                        Status Pendaftaran
                    </div>

                    <div class="detail-info-value">
                        <span class="detail-status {{ $statusClass }}">
                            {{ $statusLabel }}
                        </span>
                    </div>
                </div>

                {{-- Tanggal --}}
                <div class="detail-info-row">
                    <div class="detail-info-label">
                        Tanggal Daftar
                    </div>

                    <div class="detail-info-value">
                        {{ $pendaftaran->tanggal_daftar
                            ? \Carbon\Carbon::parse($pendaftaran->tanggal_daftar)->format('d/m/Y H:i')
                            : '-' }}
                    </div>
                </div>

            </div>

            {{-- UPDATE STATUS --}}
            <div class="detail-action-panel">

                <div class="detail-action-heading">
                    <div class="detail-action-icon">
                        <i class="bi bi-sliders"></i>
                    </div>

                    <div>
                        <h5>Keputusan Pendaftaran</h5>
                        <p>Kelola hasil verifikasi calon anggota</p>
                    </div>
                </div>

                <div class="detail-action-buttons">

                    <form
                        action="{{ route('admin.pendaftaran.accept', $pendaftaran->id_pendaftaran) }}"
                        method="POST"
                        onsubmit="return confirm('Terima pendaftar ini?')"
                    >
                        @csrf
                        @method('PUT')

                        <button type="submit" class="detail-btn-accept">
                            <i class="bi bi-check-circle"></i>
                            Diterima
                        </button>
                    </form>

                    <form
                        action="{{ route('admin.pendaftaran.reject', $pendaftaran->id_pendaftaran) }}"
                        method="POST"
                        onsubmit="return confirm('Tolak pendaftar ini?')"
                    >
                        @csrf
                        @method('PUT')

                        <button type="submit" class="detail-btn-reject">
                            <i class="bi bi-x-circle"></i>
                            Ditolak
                        </button>
                    </form>

                </div>

                {{-- Keterangan Status --}}
                <div class="detail-status-message {{ $statusClass }}">

                    @if($status == 'menunggu')
                        <i class="bi bi-hourglass-split"></i>
                        <span>
                            Pendaftar masih menunggu verifikasi.
                            Silakan tentukan keputusan pendaftaran.
                        </span>

                    @elseif($status == 'diterima')
                        <i class="bi bi-check-circle-fill"></i>
                        <span>
                            Pendaftar ini sudah diterima sebagai calon anggota.
                        </span>

                    @elseif($status == 'ditolak')
                        <i class="bi bi-x-circle-fill"></i>
                        <span>
                            Pendaftaran ini telah ditolak.
                        </span>
                    @endif

                </div>

            </div>

        </div>

        {{-- KOLOM KANAN: BERKAS --}}
        <div class="detail-panel">

            <div class="detail-panel-header">
                <div class="detail-panel-title">
                    <i class="bi bi-folder2-open"></i>
                    <h5>Berkas Pendaftaran</h5>
                </div>

                <span class="detail-document-count">
                    {{ $jenisBerkas->count() }} Dokumen
                </span>
            </div>

            <div class="detail-document-list">

                @forelse($jenisBerkas as $berkas)

                    @php
                        $uploaded = $pendaftaran->berkas
                            ->firstWhere('id_jenis', $berkas->id_jenis);
                    @endphp

                    <div class="detail-document-item">

                        <div class="detail-document-info">

                            <div class="detail-document-icon">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>

                            <div class="detail-document-name">
                                <h6>{{ $berkas->nama_jenis }}</h6>

                                @if($uploaded)
                                    <span class="document-uploaded">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Berhasil diunggah
                                    </span>
                                @else
                                    <span class="document-missing">
                                        <i class="bi bi-exclamation-circle"></i>
                                        Belum diunggah
                                    </span>
                                @endif
                            </div>

                        </div>

                        <div class="detail-document-action">

                            @if($uploaded)
                                <a
                                    href="{{ route('admin.pendaftaran.download-berkas', $uploaded->id_berkas) }}"
                                    class="detail-download-btn"
                                >
                                    <i class="bi bi-download"></i>
                                    Download
                                </a>
                            @else
                                <span class="detail-no-file">-</span>
                            @endif

                        </div>

                    </div>

                @empty

                    <div class="detail-document-empty">
                        <i class="bi bi-folder2-open"></i>
                        <h6>Belum Ada Jenis Berkas</h6>
                        <p>Belum ada dokumen yang perlu dikumpulkan.</p>
                    </div>

                @endforelse

            </div>

            {{-- Ringkasan Berkas --}}
            @php
                $uploadedCount = $pendaftaran->berkas
                    ->whereIn('id_jenis', $jenisBerkas->pluck('id_jenis'))
                    ->count();

                $totalDocuments = $jenisBerkas->count();
            @endphp

            <div class="detail-document-summary">
                <div>
                    <span>Kelengkapan Berkas</span>
                    <strong>{{ $uploadedCount }} / {{ $totalDocuments }}</strong>
                </div>

                <div class="detail-progress">
                    <div
                        class="detail-progress-bar"
                        style="width: {{ $totalDocuments > 0 ? min(100, ($uploadedCount / $totalDocuments) * 100) : 0 }}%"
                    ></div>
                </div>

                <small>
                    {{ $totalDocuments > 0
                        ? round(($uploadedCount / $totalDocuments) * 100) . '% dokumen telah diunggah'
                        : 'Belum ada dokumen' }}
                </small>
            </div>

        </div>

    </div>

</div>

@endsection
