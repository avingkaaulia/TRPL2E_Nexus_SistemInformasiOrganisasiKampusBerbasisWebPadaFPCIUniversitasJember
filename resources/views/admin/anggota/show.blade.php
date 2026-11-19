
{{-- resources/views/admin/anggota/show.blade.php --}}
@extends('layouts.admin')

@section('title', 'Detail Anggota - Admin FPCI UNEJ')
@section('page-title', 'Detail Anggota')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/anggota.css') }}">
@endpush

@section('content')

@php
    $user = $anggota->user;
    $nama = optional($user)->nama ?? '-';
    $username = optional($user)->username ?? '-';
    $email = optional($user)->email ?? '-';
    $tanggalDaftar = optional($user)->tanggal_daftar;
@endphp

<div class="admin-card member-detail-card">

    {{-- Header --}}
    <div class="admin-card-header member-detail-header">
        <div class="member-header-title">
            <i class="bi bi-person-badge"></i>
            <h4>Informasi Anggota</h4>
        </div>

        <a href="{{ route('admin.anggota.index') }}" class="member-back-btn">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- Content --}}
    <div class="member-detail-body">
        <div class="row g-4">

            {{-- Profile --}}
            <div class="col-lg-4">
                <div class="member-profile-card">

                    <div class="member-avatar-wrapper">
                        @if($anggota->foto)
                            <img
                                src="{{ asset($anggota->foto) }}"
                                alt="Foto {{ $nama }}"
                                class="member-avatar"
                            >
                        @else
                            <div class="member-avatar-placeholder">
                                <i class="bi bi-person"></i>
                            </div>
                        @endif
                    </div>

                    <h3 class="member-profile-name">{{ $nama }}</h3>

                    <p class="member-profile-position">
                        {{ $anggota->jabatan ?? 'Anggota' }}
                    </p>

                    <div class="member-profile-meta">
                        <span>
                            <i class="bi bi-diagram-3"></i>
                            {{ $anggota->divisi->nama_divisi ?? 'Belum ada divisi' }}
                        </span>

                        <span>
                            <i class="bi bi-calendar3"></i>
                            Periode {{ $anggota->periode ?? '-' }}
                        </span>
                    </div>

                    @if($anggota->link)
                        <a href="{{ $anggota->link }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="member-instagram-btn">
                            <i class="bi bi-instagram"></i>
                            Instagram
                            <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                    @endif

                </div>
            </div>

            {{-- Detail Information --}}
            <div class="col-lg-8">
                <div class="member-information-card">

                    <div class="member-section-heading">
                        <div>
                            <h5>Data Anggota</h5>
                            <p>Informasi lengkap anggota FPCI UNEJ</p>
                        </div>
                        <i class="bi bi-person-vcard"></i>
                    </div>

                    <div class="member-information-list">

                        <div class="member-info-row">
                            <div class="member-info-label">No Urut</div>
                            <div class="member-info-value">
                                {{ $anggota->no_urut ?? '-' }}
                            </div>
                        </div>

                        <div class="member-info-row">
                            <div class="member-info-label">Nama Lengkap</div>
                            <div class="member-info-value">
                                {{ $nama }}
                            </div>
                        </div>

                        <div class="member-info-row">
                            <div class="member-info-label">Username</div>
                            <div class="member-info-value">
                                {{ $username }}
                            </div>
                        </div>

                        <div class="member-info-row">
                            <div class="member-info-label">Email</div>
                            <div class="member-info-value">
                                {{ $email }}
                            </div>
                        </div>

                        <div class="member-info-row">
                            <div class="member-info-label">Divisi</div>
                            <div class="member-info-value">
                                {{ $anggota->divisi->nama_divisi ?? '-' }}
                            </div>
                        </div>

                        <div class="member-info-row">
                            <div class="member-info-label">Jabatan</div>
                            <div class="member-info-value">
                                {{ $anggota->jabatan ?? '-' }}
                            </div>
                        </div>

                        <div class="member-info-row">
                            <div class="member-info-label">Periode</div>
                            <div class="member-info-value">
                                {{ $anggota->periode ?? '-' }}
                            </div>
                        </div>

                        <div class="member-info-row">
                            <div class="member-info-label">Tanggal Bergabung</div>
                            <div class="member-info-value">
                                @if($tanggalDaftar)
                                    {{ \Carbon\Carbon::parse($tanggalDaftar)->translatedFormat('d F Y') }}
                                @else
                                    -
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection
