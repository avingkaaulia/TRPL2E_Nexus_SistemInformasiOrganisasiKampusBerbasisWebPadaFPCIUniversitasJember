
{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.admin')

@section('title', 'Dashboard - Admin FPCI UNEJ')
@section('page-title', 'Dashboard')

@section('content')

{{-- STATS CARDS: TETAP SEPERTI SEMULA --}}
<div class="stats-row">
    <a href="{{ route('admin.posts.index') }}" class="stat-card text-decoration-none">
        <div class="stat-info">
            <h2>{{ $totalPosts }}</h2>
            <p>Total Postingan</p>
        </div>
        <div class="stat-icon">
            <i class="bi bi-file-post"></i>
        </div>
    </a>

    <a href="{{ route('admin.writings.pending') }}" class="stat-card text-decoration-none">
        <div class="stat-info">
            <h2>{{ $totalKarya }}</h2>
            <p>Total Karya</p>
        </div>
        <div class="stat-icon">
            <i class="bi bi-book"></i>
        </div>
    </a>

    <a href="{{ route('admin.anggota.index') }}" class="stat-card text-decoration-none">
        <div class="stat-info">
            <h2>{{ $totalAnggota }}</h2>
            <p>Total Anggota</p>
        </div>
        <div class="stat-icon">
            <i class="bi bi-people"></i>
        </div>
    </a>

    <a href="{{ route('admin.comments.index') }}" class="stat-card text-decoration-none">
        <div class="stat-info">
            <h2>{{ $totalComments }}</h2>
            <p>Total Komentar</p>
        </div>
        <div class="stat-icon">
            <i class="bi bi-chat-dots"></i>
        </div>
    </a>
</div>


{{-- POSTINGAN TERBARU & KOMENTAR TERBARU --}}
<div class="dashboard-grid">

    {{-- POSTINGAN TERBARU --}}
    <div class="admin-card dashboard-panel">
        <div class="admin-card-header">
            <h4>
                <i class="bi bi-clock-history me-2"></i>
                Postingan Terbaru
            </h4>
            <a href="{{ route('admin.posts.index') }}" class="dashboard-link">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="dashboard-list">
            @forelse($recentPosts as $post)
                <div class="dashboard-list-item">
                    <div class="dashboard-list-content">
                        <i class="bi bi-file-earmark-text dashboard-item-icon"></i>
                        <a href="{{ route('admin.posts.edit', $post->id_post) }}">
                            {{ Str::limit($post->title, 40) }}
                        </a>
                    </div>

                    @php
                        $class = 'badge-publish';

                        if($post->status == 'draft') {
                            $class = 'badge-draft';
                        } elseif($post->status == 'pending') {
                            $class = 'badge-pending';
                        }
                    @endphp

                    <span class="badge-status {{ $class }}">
                        {{ $post->status }}
                    </span>
                </div>
            @empty
                <div class="dashboard-empty">
                    <i class="bi bi-inbox"></i>
                    <p>Belum ada postingan</p>
                </div>
            @endforelse
        </div>
    </div>


    {{-- KOMENTAR TERBARU --}}
    <div class="admin-card dashboard-panel">
        <div class="admin-card-header">
            <h4>
                <i class="bi bi-chat-dots me-2"></i>
                Komentar Terbaru
            </h4>
            <a href="{{ route('admin.comments.index') }}" class="dashboard-link">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="dashboard-list">
            @forelse($recentComments as $comment)
                <div class="dashboard-list-item">
                    <div class="dashboard-comment">
                        <div class="dashboard-comment-icon">
                            <i class="bi bi-chat-left-text"></i>
                        </div>

                        <div class="dashboard-comment-content">
                            <p>{{ Str::limit($comment->isi_komentar, 45) }}</p>
                            <small>{{ $comment->nama_pengunjung }}</small>
                        </div>
                    </div>
                </div>
            @empty
                <div class="dashboard-empty">
                    <i class="bi bi-chat"></i>
                    <p>Belum ada komentar</p>
                </div>
            @endforelse
        </div>
    </div>

</div>


{{-- KATEGORI & PENDAFTARAN --}}
<div class="dashboard-grid">

    {{-- POSTINGAN PER KATEGORI --}}
    <div class="admin-card dashboard-panel">
        <div class="admin-card-header">
            <h4>
                <i class="bi bi-tags me-2"></i>
                Postingan per Kategori
            </h4>
            <a href="{{ route('admin.categories.index') }}" class="dashboard-link">
                Kelola <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="dashboard-list">
            @forelse($categoryStats as $cat)
                <div class="dashboard-list-item">
                    <a href="{{ route('admin.posts.index') }}?category={{ $cat->id_category }}"
                       class="dashboard-category-name">
                        <i class="bi bi-folder2-open"></i>
                        {{ $cat->category_name }}
                    </a>

                    <span class="dashboard-category-count">
                        {{ $cat->posts_count }} postingan
                    </span>
                </div>
            @empty
                <div class="dashboard-empty">
                    <i class="bi bi-folder2"></i>
                    <p>Belum ada kategori</p>
                </div>
            @endforelse
        </div>
    </div>


    {{-- PENDAFTARAN ANGGOTA --}}
    <div class="admin-card dashboard-panel">
        <div class="admin-card-header">
            <h4>
                <i class="bi bi-person-plus me-2"></i>
                Pendaftaran Anggota
            </h4>
            <a href="{{ route('admin.pendaftaran.index') }}" class="dashboard-link">
                Kelola <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="dashboard-registration">

            <div class="dashboard-registration-item">
                <div>
                    <i class="bi bi-people me-2"></i>
                    Total Pendaftar
                </div>
                <strong>{{ $totalPendaftaran }}</strong>
            </div>

            <div class="dashboard-registration-item">
                <div>
                    <i class="bi bi-hourglass-split me-2"></i>
                    Menunggu Verifikasi
                </div>
                <span class="dashboard-count-warning">
                    {{ $pendingPendaftaran }}
                </span>
            </div>

            <div class="dashboard-registration-item">
                <div>
                    <i class="bi bi-check-circle me-2"></i>
                    Sudah Diverifikasi
                </div>
                <strong>{{ $totalPendaftaran - $pendingPendaftaran }}</strong>
            </div>

        </div>

        <div class="dashboard-registration-actions">
            <a href="{{ route('admin.pendaftaran.index') }}?status=menunggu"
               class="btn-dashboard-warning">
                <i class="bi bi-eye me-1"></i> Lihat Menunggu
            </a>

            <a href="{{ route('admin.pendaftaran.periode') }}"
               class="btn-dashboard-info">
                <i class="bi bi-calendar-check me-1"></i> Atur Periode
            </a>
        </div>
    </div>

</div>


{{-- STATISTIK USER --}}
<div class="admin-card dashboard-panel dashboard-user-panel mt-4">

    <div class="admin-card-header">
        <h4>
            <i class="bi bi-people me-2"></i>
            Statistik User
        </h4>

        <a href="{{ route('admin.users.index') }}" class="dashboard-link">
            Kelola User <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="dashboard-user-grid">

        <div class="dashboard-user-item">
            <div class="dashboard-user-icon">
                <i class="bi bi-shield-lock"></i>
            </div>
            <div>
                <h3>{{ $totalAdmin }}</h3>
                <p>Admin</p>
            </div>
        </div>

        <div class="dashboard-user-item">
            <div class="dashboard-user-icon">
                <i class="bi bi-person"></i>
            </div>
            <div>
                <h3>{{ $totalAnggotaUser }}</h3>
                <p>Anggota (User)</p>
            </div>
        </div>

        <div class="dashboard-user-item">
            <div class="dashboard-user-icon">
                <i class="bi bi-person-plus"></i>
            </div>
            <div>
                <h3>{{ $totalPendaftaran }}</h3>
                <p>Calon Anggota</p>
            </div>
        </div>

    </div>

</div>

@endsection
