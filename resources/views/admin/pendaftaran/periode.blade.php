{{-- resources/views/admin/pendaftaran/periode.blade.php --}}
@extends('layouts.admin')

@section('title', 'Kelola Periode Pendaftaran - Admin FPCI UNEJ')
@section('page-title', 'Kelola Periode Pendaftaran')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pendaftaran.css') }}">
@endpush


@section('content')

<div class="periode-page">

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Status Pendaftaran --}}
    <div class="periode-status {{ ($config->is_open ?? 0) == 1 ? 'status-open' : 'status-closed' }}">
        <div class="status-icon">
            <i class="bi {{ ($config->is_open ?? 0) == 1 ? 'bi-unlock-fill' : 'bi-lock-fill' }}"></i>
        </div>

        <div class="status-content">
            <h5>
                Pendaftaran
                {{ ($config->is_open ?? 0) == 1 ? 'Sedang Terbuka' : 'Sedang Ditutup' }}
            </h5>

            <p>
                @if(($config->is_open ?? 0) == 1)
                    Silakan aktifkan periode pendaftaran yang ingin dibuka untuk anggota baru.
                @else
                    Pendaftaran sedang ditutup. Aktifkan melalui menu Konfigurasi Pendaftaran terlebih dahulu.
                @endif
            </p>
        </div>

        <span class="status-label">
            {{ ($config->is_open ?? 0) == 1 ? 'TERBUKA' : 'TERTUTUP' }}
        </span>
    </div>

    {{-- Navigasi --}}
    
<div class="periode-actions">
    <a href="{{ route('admin.pendaftaran.index') }}"
       class="periode-btn btn-back">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Pendaftaran
    </a>

    <a href="{{ route('admin.pendaftaran.config') }}"
       class="periode-btn btn-config">
        <i class="bi bi-gear"></i>
        Konfigurasi Pendaftaran
    </a>
</div>


    {{-- Konten Utama --}}
    <div class="row g-4">

        {{-- Form Tambah Periode --}}
        <div class="col-lg-5">
            <div class="admin-card periode-card">

                <div class="periode-card-header">
                    <div class="periode-heading-icon">
                        <i class="bi bi-plus-lg"></i>
                    </div>
                    <div>
                        <h4>Tambah Periode Baru</h4>
                        <p>Buat jadwal pendaftaran anggota</p>
                    </div>
                </div>

                <form action="{{ route('admin.pendaftaran.periode.store') }}" method="POST">
                    @csrf

                    <div class="periode-form-body">

                        <div class="mb-3">
                            <label class="form-label">Tahun Ajaran <span>*</span></label>
                            <input type="text" name="tahun_ajaran"
                                   class="form-control"
                                   required placeholder="Contoh: 2025/2026">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Periode <span>*</span></label>
                            <input type="text" name="nama_periode"
                                   class="form-control"
                                   required placeholder="Contoh: Gelombang 1">
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Tanggal Mulai <span>*</span></label>
                                    <input type="date" name="tanggal_mulai"
                                           class="form-control" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Tanggal Selesai <span>*</span></label>
                                    <input type="date" name="tanggal_selesai"
                                           class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kuota Pendaftar <span>*</span></label>
                            <input type="number" name="kuota"
                                   class="form-control" required min="1" value="100">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control"
                                      rows="3"
                                      placeholder="Masukkan deskripsi periode pendaftaran..."></textarea>
                        </div>

                        @if(($config->is_open ?? 0) == 0)
                            <div class="periode-warning">
                                <i class="bi bi-info-circle-fill"></i>
                                <span>Pendaftaran sedang ditutup. Periode baru akan dibuat dengan status tidak aktif.</span>
                            </div>
                        @endif

                        <button type="submit" class="btn-save-periode">
                            <i class="bi bi-save"></i>
                            Simpan Periode
                        </button>

                    </div>
                </form>
            </div>
        </div>

        {{-- Daftar Periode --}}
        <div class="col-lg-7">
            <div class="admin-card periode-card">

                <div class="periode-card-header">
                    <div class="periode-heading-icon">
                        <i class="bi bi-calendar3"></i>
                    </div>
                    <div>
                        <h4>Daftar Periode Pendaftaran</h4>
                        <p>Kelola seluruh jadwal penerimaan anggota</p>
                    </div>

                    <span class="periode-total">
                        {{ $periode->count() }} Periode
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table periode-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Periode</th>
                                <th>Tahun Ajaran</th>
                                <th>Tanggal</th>
                                <th>Kuota</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($periode as $p)
                                <tr>
                                    <td class="periode-id">#{{ $p->id_periode }}</td>

                                    <td>
                                        <strong>{{ $p->nama_periode }}</strong>
                                    </td>

                                    <td>{{ $p->tahun_ajaran }}</td>

                                    <td>
                                        <div class="periode-date">
                                            {{ \Carbon\Carbon::parse($p->tanggal_mulai)->format('d/m/Y') }}
                                            <span>s/d</span>
                                            {{ \Carbon\Carbon::parse($p->tanggal_selesai)->format('d/m/Y') }}
                                        </div>
                                    </td>

                                    <td>
                                        <span class="quota-badge">
                                            <i class="bi bi-people"></i>
                                            {{ $p->kuota }}
                                        </span>
                                    </td>

                                    <td>
                                        @if($p->is_active)
                                            <span class="periode-badge badge-active">
                                                <i class="bi bi-check-circle-fill"></i> Aktif
                                            </span>
                                        @else
                                            <span class="periode-badge badge-inactive">
                                                <i class="bi bi-x-circle-fill"></i> Tidak Aktif
                                            </span>
                                        @endif
                                    </td>

                                    
<td class="text-center">
    <div class="dropdown periode-dropdown">

        <button class="periode-action-toggle"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false">
            <i class="bi bi-three-dots-vertical"></i>
        </button>

        <ul class="dropdown-menu dropdown-menu-end periode-action-menu">

            <li>
                <button type="button"
                        class="dropdown-item"
                        data-bs-toggle="modal"
                        data-bs-target="#editModal{{ $p->id_periode }}">
                    <i class="bi bi-pencil me-2"></i>
                    Edit Periode
                </button>
            </li>

            <li><hr class="dropdown-divider"></li>

            <li>
                <form action="{{ route('admin.pendaftaran.periode.destroy', $p->id_periode) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin hapus periode {{ $p->nama_periode }}?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="dropdown-item text-danger">
                        <i class="bi bi-trash me-2"></i>
                        Hapus
                    </button>
                </form>
            </li>

        </ul>
    </div>
</td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="bi bi-calendar-x empty-icon"></i>
                                        <p class="mb-0 mt-2">Belum ada periode pendaftaran.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>
</div>


<!-- Modal Edit Periode -->
@foreach($periode as $p)
<div class="modal fade" id="editModal{{ $p->id_periode }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.pendaftaran.periode.update', $p->id_periode) }}" method="POST" id="formEditPeriode{{ $p->id_periode }}">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Periode: {{ $p->nama_periode }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Tahun Ajaran</label>
                        <input type="text" name="tahun_ajaran" class="form-control" value="{{ $p->tahun_ajaran }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama Periode</label>
                        <input type="text" name="nama_periode" class="form-control" value="{{ $p->nama_periode }}" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Tanggal Mulai</label>
                                <input type="date" name="tanggal_mulai" class="form-control" value="{{ $p->tanggal_mulai }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Tanggal Selesai</label>
                                <input type="date" name="tanggal_selesai" class="form-control" value="{{ $p->tanggal_selesai }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Kuota</label>
                        <input type="number" name="kuota" class="form-control" value="{{ $p->kuota }}" required>
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="is_active" value="1" class="form-check-input" 
                                   id="is_active_checkbox_{{ $p->id_periode }}" 
                                   {{ $p->is_active ? 'checked' : '' }}
                                   {{ ($config->is_open ?? 0) == 0 ? 'disabled' : '' }}>
                            <label class="form-check-label fw-bold" for="is_active_checkbox_{{ $p->id_periode }}">
                                Aktifkan periode ini
                            </label>
                        </div>
                        <small class="text-muted">
                            @if(($config->is_open ?? 0) == 0)
                                ⚠️ Pendaftaran sedang ditutup. Buka konfigurasi pendaftaran terlebih dahulu.
                            @else
                                Hanya satu periode yang boleh aktif dalam satu waktu
                            @endif
                        </small>
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3">{{ $p->deskripsi }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection