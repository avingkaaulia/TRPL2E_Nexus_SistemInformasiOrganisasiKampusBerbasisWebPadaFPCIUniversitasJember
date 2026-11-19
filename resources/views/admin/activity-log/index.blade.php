
@extends('layouts.admin')

@section('title', 'Log Aktivitas - Admin FPCI UNEJ')
@section('page-title', 'Histori / Log Aktivitas')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/activity-log.css') }}">
@endpush

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i>
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- STATISTIK --}}
<div class="row g-3 activity-stats">
    <div class="col-md-4">
        <div class="activity-stat-card">
            <div>
                <h2>{{ $totalLogs }}</h2>
                <p>Total Aktivitas</p>
            </div>
            <div class="activity-stat-icon">
                <i class="bi bi-clock-history"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="activity-stat-card">
            <div>
                <h2>{{ $todayLogs }}</h2>
                <p>Aktivitas Hari Ini</p>
            </div>
            <div class="activity-stat-icon">
                <i class="bi bi-calendar-check"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="activity-stat-card">
            <div>
                <h2>{{ $activeUsers }}</h2>
                <p>User Aktif Hari Ini</p>
            </div>
            <div class="activity-stat-icon">
                <i class="bi bi-people"></i>
            </div>
        </div>
    </div>
</div>

{{-- FILTER --}}
<div class="admin-card activity-filter-card">
    <div class="admin-card-header">
        <h4><i class="bi bi-funnel me-2"></i> Filter Log</h4>
    </div>

    <form method="GET"
          action="{{ route('admin.activity-log.index') }}"
          class="row g-3 align-items-end activity-filter">

        <div class="col-md-2">
            <label>User</label>
            <select name="user_id" class="form-select">
                <option value="">Semua User</option>
                @foreach($users as $u)
                    <option value="{{ $u->id_user }}"
                        {{ request('user_id') == $u->id_user ? 'selected' : '' }}>
                        {{ $u->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label>Jenis Aksi</label>
            <select name="action" class="form-select">
                <option value="">Semua Aksi</option>
                @foreach($actions as $a)
                    <option value="{{ $a }}"
                        {{ request('action') == $a ? 'selected' : '' }}>
                        {{ ucfirst($a) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label>Dari Tanggal</label>
            <input type="date" name="dari" class="form-control"
                   value="{{ request('dari') }}">
        </div>

        <div class="col-md-2">
            <label>Sampai Tanggal</label>
            <input type="date" name="sampai" class="form-control"
                   value="{{ request('sampai') }}">
        </div>

        <div class="col-md-2">
            <label>Kata Kunci</label>
            <input type="text" name="cari" class="form-control"
                   placeholder="Cari aktivitas..."
                   value="{{ request('cari') }}">
        </div>

        <div class="col-md-1">
            <button type="submit" class="activity-filter-btn">
                <i class="bi bi-search"></i>
                <span>Filter</span>
            </button>
        </div>

        <div class="col-md-1">
            <a href="{{ route('admin.activity-log.index') }}"
               class="activity-reset-btn">
                <i class="bi bi-arrow-counterclockwise"></i>
                <span>Reset</span>
            </a>
        </div>
    </form>
</div>

{{-- DAFTAR AKTIVITAS --}}
<div class="admin-card activity-list-card">

    <div class="activity-list-header">
        <div>
            <h4><i class="bi bi-list-ul me-2"></i> Daftar Aktivitas</h4>
            <p>Riwayat seluruh aktivitas pengguna pada website</p>
        </div>

        <div class="activity-header-actions">
            <span class="activity-total">
                <i class="bi bi-journal-text me-1"></i>
                {{ $logs->total() }} Log
            </span>

            <button type="button" class="activity-clear-btn"
                    data-bs-toggle="modal"
                    data-bs-target="#clearModal">
                <i class="bi bi-trash me-1"></i>
                Bersihkan Log Lama
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="admin-table activity-table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>User</th>
                    <th>Aksi</th>
                    <th>Deskripsi Aktivitas</th>
                    <th>IP Address</th>
                </tr>
            </thead>

            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td class="activity-time">
                        <strong>{{ $log->created_at->diffForHumans() }}</strong>
                        <small>{{ $log->created_at->format('d/m/Y H:i') }}</small>
                    </td>

                    <td>
                        <div class="activity-user">
                            <span class="activity-user-icon">
                                <i class="bi bi-person"></i>
                            </span>
                            <strong>{{ $log->user_name ?? 'Guest' }}</strong>
                        </div>
                    </td>

                    <td>
                        <span class="activity-badge badge-{{ $log->action_color }}">
                            {{ $log->action_label }}
                        </span>
                    </td>

                    <td class="activity-description">
                        {{ $log->description }}
                    </td>

                    <td>
                        <code class="activity-ip">
                            {{ $log->ip_address ?? '-' }}
                        </code>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="5">
                        <div class="activity-empty">
                            <i class="bi bi-inbox"></i>
                            <h5>Belum Ada Aktivitas</h5>
                            <p>Riwayat aktivitas akan muncul di sini setelah pengguna melakukan aktivitas.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($logs->hasPages())
    <div class="pagination-wrapper">
        {{ $logs->appends(request()->query())->links('vendor.pagination.custom') }}
    </div>
    @endif
</div>

{{-- MODAL BERSIHKAN LOG --}}
<div class="modal fade" id="clearModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content activity-modal">

            <form action="{{ route('admin.activity-log.clear') }}" method="POST">
                @csrf
                @method('DELETE')

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-trash me-2"></i>
                        Bersihkan Log Lama
                    </h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="activity-modal-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        <div>
                            <strong>Perhatian!</strong>
                            <p>Log aktivitas yang dihapus tidak dapat dikembalikan.</p>
                        </div>
                    </div>

                    <label class="form-label">
                        Hapus log yang lebih lama dari:
                    </label>

                    <div class="input-group">
                        <input type="number" name="hari"
                               class="form-control" value="30"
                               min="1" required>
                        <span class="input-group-text">Hari</span>
                    </div>

                    <small class="text-muted">
                        Contoh: 30 berarti menghapus log yang berusia lebih dari 30 hari.
                    </small>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="activity-modal-delete">
                        <i class="bi bi-trash me-1"></i>
                        Hapus Log Lama
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection
