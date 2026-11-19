@extends('layouts.admin')

@section('title', 'Kelola Jenis Berkas - Admin FPCI UNEJ')
@section('page-title', 'Kelola Jenis Berkas Pendaftaran')
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pendaftaran.css') }}?v=2">
@endpush

@section('content')

<div class="jenis-berkas-page">

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Tombol Kembali --}}
    <div class="jenis-berkas-navigation">
        <a href="{{ route('admin.pendaftaran.index') }}" class="jenis-btn-back">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Pendaftaran
        </a>
    </div>

    <div class="row g-4">

        {{-- FORM TAMBAH --}}
        <div class="col-lg-5">
            <div class="admin-card jenis-form-card">

                <div class="admin-card-header jenis-card-header">
                    <h4>
                        <i class="bi bi-plus-circle"></i>
                        Tambah Jenis Berkas
                    </h4>
                </div>

                <form action="{{ route('admin.pendaftaran.jenis-berkas.store') }}"
                      method="POST">
                    @csrf

                    <div class="jenis-form-body">

                        <div class="mb-3">
                            <label class="form-label">
                                Nama Jenis <span>*</span>
                            </label>
                            <input type="text"
                                   name="nama_jenis"
                                   class="form-control"
                                   placeholder="Contoh: Surat Pernyataan"
                                   required>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox"
                                       name="is_required"
                                       value="1"
                                       class="form-check-input"
                                       id="is_required">

                                <label class="form-check-label"
                                       for="is_required">
                                    Wajib diupload
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Format File <span>*</span>
                            </label>

                            <select name="file_type"
                                    class="form-select"
                                    required>
                                <option value="jpg,png">JPG, PNG</option>
                                <option value="pdf">PDF</option>
                                <option value="jpg,png,pdf">JPG, PNG, PDF</option>
                                <option value="doc,docx">DOC, DOCX</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Max Size (KB) <span>*</span>
                            </label>

                            <input type="number"
                                   name="max_size"
                                   class="form-control"
                                   value="2048"
                                   min="1"
                                   required>

                            <small class="text-muted">
                                2048 KB = 2 MB
                            </small>
                        </div>

                        <button type="submit" class="jenis-btn-save">
                            <i class="bi bi-save"></i>
                            Simpan Jenis Berkas
                        </button>

                    </div>
                </form>

            </div>
        </div>

        {{-- DAFTAR JENIS BERKAS --}}
        <div class="col-lg-7">
            <div class="admin-card jenis-table-card">

                <div class="admin-card-header jenis-card-header">
                    <h4>
                        <i class="bi bi-file-earmark-text"></i>
                        Daftar Jenis Berkas
                    </h4>

                    <span class="jenis-total">
                        {{ $jenisBerkas->count() }} Jenis
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="admin-table jenis-table">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Jenis</th>
                                <th>Wajib</th>
                                <th>Format</th>
                                <th>Max Size</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($jenisBerkas as $jenis)
                            <tr>
                                <td class="jenis-id">
                                    {{ $jenis->id_jenis }}
                                </td>

                                <td>
                                    <strong>{{ $jenis->nama_jenis }}</strong>
                                </td>

                                <td>
                                    @if($jenis->is_required)
                                        <span class="jenis-badge jenis-required">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Ya
                                        </span>
                                    @else
                                        <span class="jenis-badge jenis-optional">
                                            <i class="bi bi-dash-circle-fill"></i>
                                            Tidak
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="jenis-format">
                                        {{ strtoupper(str_replace(',', ', ', $jenis->file_type)) }}
                                    </span>
                                </td>

                                <td>
                                    {{ number_format($jenis->max_size / 1024, 1) }} MB
                                </td>

                                {{-- DROPDOWN AKSI --}}
                                <td class="text-center">
                                    <div class="dropdown jenis-action-dropdown">

                                        <button class="jenis-btn-action"
                                                type="button"
                                                data-bs-toggle="dropdown"
                                                aria-expanded="false">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end jenis-dropdown-menu">

                                            <li>
                                                <button type="button"
                                                        class="dropdown-item"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editModal{{ $jenis->id_jenis }}">
                                                    <i class="bi bi-pencil me-2"></i>
                                                    Edit
                                                </button>
                                            </li>

                                            <li><hr class="dropdown-divider"></li>

                                            <li>
                                                <form action="{{ route('admin.pendaftaran.jenis-berkas.destroy', $jenis->id_jenis) }}"
                                                      method="POST">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="dropdown-item text-danger"
                                                            onclick="return confirm('Hapus jenis berkas ini?')">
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
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-inbox jenis-empty-icon"></i>
                                    <p class="mt-2 mb-0">Belum ada jenis berkas.</p>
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

{{-- MODAL EDIT --}}
@foreach($jenisBerkas as $jenis)
<div class="modal fade"
     id="editModal{{ $jenis->id_jenis }}"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="{{ route('admin.pendaftaran.jenis-berkas.update', $jenis->id_jenis) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-pencil-square me-2"></i>
                        Edit Jenis Berkas
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Nama Jenis</label>
                        <input type="text"
                               name="nama_jenis"
                               class="form-control"
                               value="{{ $jenis->nama_jenis }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox"
                                   name="is_required"
                                   value="1"
                                   class="form-check-input"
                                   id="is_required{{ $jenis->id_jenis }}"
                                   {{ $jenis->is_required ? 'checked' : '' }}>

                            <label class="form-check-label"
                                   for="is_required{{ $jenis->id_jenis }}">
                                Wajib diupload
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Format File</label>

                        <select name="file_type" class="form-select">
                            <option value="jpg,png" {{ $jenis->file_type == 'jpg,png' ? 'selected' : '' }}>JPG, PNG</option>
                            <option value="pdf" {{ $jenis->file_type == 'pdf' ? 'selected' : '' }}>PDF</option>
                            <option value="jpg,png,pdf" {{ $jenis->file_type == 'jpg,png,pdf' ? 'selected' : '' }}>JPG, PNG, PDF</option>
                            <option value="doc,docx" {{ $jenis->file_type == 'doc,docx' ? 'selected' : '' }}>DOC, DOCX</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Max Size (KB)</label>

                        <input type="number"
                               name="max_size"
                               class="form-control"
                               value="{{ $jenis->max_size }}"
                               min="1"
                               required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endforeach

@endsection
