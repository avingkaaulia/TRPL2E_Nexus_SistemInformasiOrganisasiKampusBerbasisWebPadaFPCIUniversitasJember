
{{-- resources/views/admin/logo/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Kelola Logo - Admin FPCI UNEJ')
@section('page-title', 'Kelola Logo Website')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/logo.css') }}">
@endpush

@section('content')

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

@if($errors->any())
<div class="alert alert-danger">
    <strong>Terjadi kesalahan:</strong>
    <ul class="mb-0 mt-2">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="logo-page">

    {{-- CARD LOGO DAN FAVICON --}}
    <div class="row g-4">

        {{-- LOGO WEBSITE --}}
        <div class="col-lg-6">
            <div class="admin-card logo-card">

                <div class="logo-card-header">
                    <div class="logo-heading-icon">
                        <i class="bi bi-image"></i>
                    </div>
                    <div>
                        <h4>Logo Website</h4>
                        <p>Kelola logo utama website FPCI UNEJ</p>
                    </div>
                </div>

                <div class="logo-display">
                    <span class="preview-caption">LOGO SAAT INI</span>

                    <img src="{{ asset($logo) }}"
                         alt="Logo Website"
                         class="logo-preview"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                    <div class="logo-placeholder" style="display:none;">
                        <i class="bi bi-image"></i>
                        <span>Logo tidak ditemukan</span>
                    </div>
                </div>

                <form action="{{ route('admin.logo.update') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="logo-form-group">
                        <label for="logo">Ganti Logo Website</label>

                        <input type="file"
                               name="logo"
                               id="logo"
                               class="form-control"
                               accept="image/jpeg,image/png,image/svg+xml"
                               required>

                        <small>
                            Format JPG, PNG, SVG. Maksimal 5 MB.
                            Ukuran rekomendasi 90 × 90 px.
                        </small>
                    </div>

                    <div id="logoPreview" class="upload-preview" style="display:none;">
                        <span>Preview Logo Baru</span>
                        <img id="previewLogo" src="#" alt="Preview Logo">
                    </div>

                    <div class="logo-form-actions">
                        <button type="submit" class="btn-logo-primary">
                            <i class="bi bi-cloud-arrow-up"></i>
                            Upload Logo
                        </button>

                        <a href="{{ route('admin.logo.reset') }}"
                           class="btn-logo-secondary"
                           onclick="return confirm('Reset logo ke default?')">
                            <i class="bi bi-arrow-counterclockwise"></i>
                            Reset Default
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- FAVICON --}}
        <div class="col-lg-6">
            <div class="admin-card logo-card">

                <div class="logo-card-header">
                    <div class="logo-heading-icon">
                        <i class="bi bi-globe"></i>
                    </div>
                    <div>
                        <h4>Favicon Website</h4>
                        <p>Kelola ikon kecil pada tab browser</p>
                    </div>
                </div>

                <div class="logo-display favicon-display">
                    <span class="preview-caption">FAVICON SAAT INI</span>

                    <img src="{{ asset($favicon) }}"
                         alt="Favicon Website"
                         class="favicon-preview"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                    <div class="logo-placeholder" style="display:none;">
                        <i class="bi bi-globe"></i>
                        <span>Favicon tidak ditemukan</span>
                    </div>
                </div>

                <form action="{{ route('admin.logo.favicon') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="logo-form-group">
                        <label for="favicon">Ganti Favicon</label>

                        <input type="file"
                               name="favicon"
                               id="favicon"
                               class="form-control"
                               accept=".ico,.png,.jpg,.jpeg"
                               required>

                        <small>
                            Format ICO, PNG, JPG. Maksimal 5 MB.
                            Ukuran rekomendasi 32 × 32 px.
                        </small>
                    </div>

                    <div id="faviconPreview" class="upload-preview" style="display:none;">
                        <span>Preview Favicon Baru</span>
                        <img id="previewFavicon" src="#" alt="Preview Favicon">
                    </div>

                    <div class="logo-form-actions">
                        <button type="submit" class="btn-logo-primary">
                            <i class="bi bi-cloud-arrow-up"></i>
                            Upload Favicon
                        </button>
                    </div>
                </form>

            </div>
        </div>

    </div>

    {{-- PREVIEW WEBSITE --}}
    <div class="admin-card website-preview-card">

        <div class="logo-card-header">
            <div class="logo-heading-icon">
                <i class="bi bi-eye"></i>
            </div>
            <div>
                <h4>Preview Logo di Website</h4>
                <p>Pratinjau penggunaan logo pada tampilan website</p>
            </div>
        </div>

        <div class="row g-4">

            <div class="col-md-6">
                <div class="website-preview-label">
                    <i class="bi bi-window"></i>
                    Navbar Website
                </div>

                <div class="website-preview navbar-preview">
                    <img src="{{ asset($logo) }}"
                         class="logo-navbar-preview"
                         alt="Logo Navbar">
                    <span>FPCI UNEJ</span>
                    <span class="preview-menu">Home &nbsp; About &nbsp; Contact</span>
                </div>
            </div>

            <div class="col-md-6">
                <div class="website-preview-label">
                    <i class="bi bi-layout-text-window"></i>
                    Footer Website
                </div>

                <div class="website-preview footer-preview">
                    <img src="{{ asset($logo) }}"
                         class="logo-footer-preview"
                         alt="Logo Footer">

                    <div>
                        <strong>FPCI UNEJ</strong>
                        <small>Foreign Policy Community of Indonesia</small>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
// Preview logo sebelum upload
document.getElementById('logo')?.addEventListener('change', function(e) {
    const file = e.target.files[0];

    if (file) {
        const reader = new FileReader();

        reader.onload = function(event) {
            document.getElementById('previewLogo').src = event.target.result;
            document.getElementById('logoPreview').style.display = 'flex';
        };

        reader.readAsDataURL(file);
    }
});

// Preview favicon sebelum upload
document.getElementById('favicon')?.addEventListener('change', function(e) {
    const file = e.target.files[0];

    if (file) {
        const reader = new FileReader();

        reader.onload = function(event) {
            document.getElementById('previewFavicon').src = event.target.result;
            document.getElementById('faviconPreview').style.display = 'flex';
        };

        reader.readAsDataURL(file);
    }
});
</script>
@endpush
