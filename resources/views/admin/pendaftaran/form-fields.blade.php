
{{-- resources/views/admin/pendaftaran/form-fields.blade.php --}}
@extends('layouts.admin')

@section('title', 'Kelola Form Fields - Admin FPCI UNEJ')
@section('page-title', 'Kelola Form Fields Pendaftaran')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pendaftaran.css') }}">
@endpush

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    <i class="bi bi-check-circle-fill me-2"></i>
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="form-fields-page">

    {{-- TOMBOL KEMBALI --}}
    <div class="form-fields-navigation">
        <a href="{{ route('admin.pendaftaran.index') }}" class="field-back-btn">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Pendaftaran
        </a>
    </div>

    <div class="row g-4">

        {{-- FORM TAMBAH FIELD --}}
        <div class="col-lg-5">
            <div class="admin-card field-form-card">

                <div class="field-card-header">
                    <div class="field-heading-icon">
                        <i class="bi bi-plus-circle"></i>
                    </div>
                    <div>
                        <h4>Tambah Field Baru</h4>
                        <p>Buat kolom tambahan untuk formulir pendaftaran</p>
                    </div>
                </div>

                <form action="{{ route('admin.pendaftaran.form-fields.store') }}"
                      method="POST" class="field-form-body">
                    @csrf

                    <div class="mb-3">
                        <label>Nama Field <span>*</span></label>
                        <input type="text" name="field_name"
                               class="form-control" required
                               placeholder="Contoh: nama_ibu, twitter">
                        <small>Hanya huruf kecil dan underscore</small>
                    </div>

                    <div class="mb-3">
                        <label>Label Field <span>*</span></label>
                        <input type="text" name="field_label"
                               class="form-control" required
                               placeholder="Contoh: Nama Ibu">
                    </div>

                    <div class="mb-3">
                        <label>Tipe Field <span>*</span></label>
                        <select name="field_type" class="form-select" required>
                            <option value="text">Text</option>
                            <option value="email">Email</option>
                            <option value="tel">Telepon</option>
                            <option value="textarea">Textarea</option>
                            <option value="number">Number</option>
                            <option value="date">Date</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Placeholder</label>
                        <input type="text" name="placeholder"
                               class="form-control"
                               placeholder="Contoh: Masukkan nama ibu">
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="is_required"
                                   value="1" class="form-check-input"
                                   id="is_required_new">
                            <label class="form-check-label"
                                   for="is_required_new">
                                Wajib diisi
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Urutan</label>
                        <input type="number" name="sort_order"
                               class="form-control" value="0">
                    </div>

                    <button type="submit" class="field-save-btn">
                        <i class="bi bi-save"></i>
                        Simpan Field
                    </button>
                </form>
            </div>
        </div>

        {{-- DAFTAR FIELD --}}
        <div class="col-lg-7">
            <div class="admin-card field-table-card">

                <div class="field-card-header">
                    <div class="field-heading-icon">
                        <i class="bi bi-layout-text-window"></i>
                    </div>
                    <div>
                        <h4>Daftar Form Fields</h4>
                        <p>Kelola seluruh kolom formulir pendaftaran</p>
                    </div>

                    <span class="field-total">
                        {{ $formFields->count() }} Fields
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="field-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Field</th>
                                <th>Label</th>
                                <th>Tipe</th>
                                <th>Wajib</th>
                                <th>Urutan</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($formFields as $field)
                            <tr>
                                <td class="field-id">{{ $field->id_field }}</td>
                                <td><strong>{{ $field->field_name }}</strong></td>
                                <td>{{ $field->field_label }}</td>
                                <td>
                                    <span class="field-type">
                                        {{ $field->field_type }}
                                    </span>
                                </td>

                                <td>
                                    @if($field->is_required)
                                        <span class="field-badge field-yes">Ya</span>
                                    @else
                                        <span class="field-badge field-no">Tidak</span>
                                    @endif
                                </td>

                                <td>{{ $field->sort_order }}</td>

                                <td>
                                    @if($field->is_active)
                                        <span class="field-badge field-active">Aktif</span>
                                    @else
                                        <span class="field-badge field-inactive">Nonaktif</span>
                                    @endif
                                </td>

                                {{-- AKSI DROPDOWN --}}
                                <td class="text-center">
                                    <div class="dropdown field-action-dropdown">
                                        <button type="button"
                                                class="field-action-toggle"
                                                data-bs-toggle="dropdown"
                                                aria-expanded="false">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end field-action-menu">
                                            <li>
                                                <button type="button"
                                                        class="dropdown-item"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editModal{{ $field->id_field }}">
                                                    <i class="bi bi-pencil me-2"></i>
                                                    Edit Field
                                                </button>
                                            </li>

                                            <li><hr class="dropdown-divider"></li>

                                            <li>
                                                <form action="{{ route('admin.pendaftaran.form-fields.destroy', $field->id_field) }}"
                                                      method="POST">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="dropdown-item text-danger"
                                                            onclick="return confirm('Hapus field {{ $field->field_label }}?')">
                                                        <i class="bi bi-trash me-2"></i>
                                                        Hapus Field
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>

                            @empty
                            <tr>
                                <td colspan="8" class="field-empty">
                                    <i class="bi bi-inbox"></i>
                                    <p>Belum ada form field</p>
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

{{-- MODAL EDIT FIELD --}}
@foreach($formFields as $field)
<div class="modal fade" id="editModal{{ $field->id_field }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content field-edit-modal">

            <form action="{{ route('admin.pendaftaran.form-fields.update', $field->id_field) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-pencil-square me-2"></i>
                        Edit Field: {{ $field->field_label }}
                    </h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Nama Field</label>
                        <input type="text" name="field_name"
                               class="form-control"
                               value="{{ $field->field_name }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Label Field</label>
                        <input type="text" name="field_label"
                               class="form-control"
                               value="{{ $field->field_label }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tipe Field</label>
                        <select name="field_type" class="form-select">
                            <option value="text" {{ $field->field_type == 'text' ? 'selected' : '' }}>Text</option>
                            <option value="email" {{ $field->field_type == 'email' ? 'selected' : '' }}>Email</option>
                            <option value="tel" {{ $field->field_type == 'tel' ? 'selected' : '' }}>Telepon</option>
                            <option value="textarea" {{ $field->field_type == 'textarea' ? 'selected' : '' }}>Textarea</option>
                            <option value="number" {{ $field->field_type == 'number' ? 'selected' : '' }}>Number</option>
                            <option value="date" {{ $field->field_type == 'date' ? 'selected' : '' }}>Date</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Placeholder</label>
                        <input type="text" name="placeholder"
                               class="form-control"
                               value="{{ $field->placeholder }}">
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="is_required"
                                   value="1" class="form-check-input"
                                   id="required_{{ $field->id_field }}"
                                   {{ $field->is_required ? 'checked' : '' }}>
                            <label class="form-check-label"
                                   for="required_{{ $field->id_field }}">
                                Wajib diisi
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Urutan</label>
                        <input type="number" name="sort_order"
                               class="form-control"
                               value="{{ $field->sort_order }}">
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="is_active"
                                   value="1" class="form-check-input"
                                   id="active_{{ $field->id_field }}"
                                   {{ $field->is_active ? 'checked' : '' }}>
                            <label class="form-check-label"
                                   for="active_{{ $field->id_field }}">
                                Aktif
                            </label>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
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
