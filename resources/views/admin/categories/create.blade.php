{{-- resources/views/admin/categories/create.blade.php --}}
@extends('layouts.admin')

@section('title', 'Tambah Kategori - Admin FPCI UNEJ')
@section('page-title', 'Tambah Kategori')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/admin-categories.css') }}">
@endpush

@section('content')
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong><i class="bi bi-exclamation-triangle-fill me-2"></i> Periksa kembali data berikut:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle-fill me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="category-form-page">
    <div class="form-card">
        <div class="form-card-head">
            <h6><i class="bi bi-plus-circle me-2"></i> Tambah Kategori Baru</h6>
        </div>

        <div class="form-card-body">
            <form action="{{ route('admin.categories.store') }}" method="POST" id="categoryForm">
                @csrf

                <div class="mb-4">
                    <label for="category_name" class="form-label">
                        Nama Kategori <span class="text-danger">*</span>
                    </label>
                    <input
                        type="text"
                        name="category_name"
                        id="category_name"
                        class="form-control @error('category_name') is-invalid @enderror"
                        value="{{ old('category_name') }}"
                        placeholder="Contoh: Berita Terbaru"
                        maxlength="100"
                        required
                        autofocus
                    >
                    <small class="text-muted">Masukkan nama kategori yang singkat dan mudah dipahami.</small>
                    @error('category_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="parent_id" class="form-label">Parent Kategori</label>
                    <select
                        name="parent_id"
                        id="parent_id"
                        class="form-select @error('parent_id') is-invalid @enderror"
                    >
                        <option value="">Tanpa Parent (Kategori Utama)</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id_category }}" {{ old('parent_id') == $cat->id_category ? 'selected' : '' }}>
                                {{ $cat->category_name }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Pilih kategori utama jika ingin membuat sub-kategori. Biarkan pilihan default untuk kategori utama.</small>
                    @error('parent_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="category-form-note">
                    <i class="bi bi-info-circle"></i>
                    <div>
                        <strong>Informasi</strong>
                        <p class="mb-0">Kategori yang disimpan akan tersedia untuk pengelompokan postingan.</p>
                    </div>
                </div>

                <div class="category-form-actions">
                    <button type="submit" class="btn-save" id="saveCategoryBtn">
                        <i class="bi bi-save me-2"></i> Simpan Kategori
                    </button>
                    <a href="{{ route('admin.categories.index') }}" class="btn-category-back">
                        <i class="bi bi-arrow-left me-2"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('categoryForm')?.addEventListener('submit', function () {
    const button = document.getElementById('saveCategoryBtn');
    if (button) {
        button.disabled = true;
        button.innerHTML = '<i class="bi bi-hourglass-split me-2"></i> Menyimpan...';
    }
});
</script>
@endpush
@endsection
